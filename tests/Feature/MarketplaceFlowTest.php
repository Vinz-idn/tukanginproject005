<?php

use App\Models\ServiceCategory;
use App\Models\PaymentTransaction;
use App\Models\ServiceRequest;
use App\Models\User;
use App\Models\UserAddress;
use App\Models\ServiceReview;
use App\Models\WorkerProfile;
use App\Services\MidtransService;
use Illuminate\Support\Facades\Config;

test('guests can browse the public marketplace pages', function () {
    $workerProfile = WorkerProfile::factory()->create();

    $this->get(route('index'))->assertSuccessful();
    $this->get(route('workers.index'))->assertSuccessful();
    $this->get(route('workers.show', $workerProfile))->assertSuccessful();
    $this->get(route('categories.index'))->assertSuccessful();
});

test('guests can search workers by active service offering and category', function () {
    $category = ServiceCategory::factory()->create([
        'name' => 'Service AC',
    ]);

    $workerProfile = WorkerProfile::factory()->create([
        'service_category_id' => $category->id,
    ]);

    $workerProfile->serviceOfferings()->create([
        'service_category_id' => $category->id,
        'title' => 'Cuci AC rumah',
        'description' => 'Perawatan AC split dan isi freon.',
        'base_price' => 150000,
        'estimated_duration' => '1-2 jam',
        'is_active' => true,
    ]);

    $this->get(route('workers.index', ['search' => 'Cuci AC']))
        ->assertSuccessful()
        ->assertSee($workerProfile->user->name);

    $this->get(route('workers.index', ['search' => 'Service AC']))
        ->assertSuccessful()
        ->assertSee($workerProfile->user->name);
});

test('customers can create service requests', function () {
    $customer = User::factory()->customer()->create();
    $address = UserAddress::factory()->create([
        'user_id' => $customer->id,
    ]);
    $workerProfile = WorkerProfile::factory()->create();

    $response = $this->actingAs($customer)->post(route('service-requests.store'), [
        'service_category_id' => $workerProfile->service_category_id,
        'user_address_id' => $address->id,
        'worker_profile_id' => $workerProfile->id,
        'title' => 'Perbaikan pompa air',
        'description' => 'Pompa air mati dan perlu dicek hari ini.',
        'location' => 'Karawang Barat',
        'service_date' => now()->addDay()->toDateString(),
        'budget_estimate' => 250000,
        'payment_method' => ServiceRequest::PAYMENT_METHOD_CASH,
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('service_requests', [
        'customer_id' => $customer->id,
        'worker_profile_id' => $workerProfile->id,
        'title' => 'Perbaikan pompa air',
        'status' => ServiceRequest::STATUS_SUBMITTED,
    ]);
});

test('completed requests can be reviewed by both customer and worker', function () {
    $customer = User::factory()->customer()->create();
    $worker = User::factory()->worker()->create();
    $workerProfile = WorkerProfile::factory()->create([
        'user_id' => $worker->id,
    ]);

    $serviceRequest = ServiceRequest::factory()->create([
        'customer_id' => $customer->id,
        'worker_profile_id' => $workerProfile->id,
        'service_category_id' => $workerProfile->service_category_id,
        'status' => ServiceRequest::STATUS_COMPLETED,
    ]);

    $this->actingAs($customer)->post(route('service-reviews.store', $serviceRequest), [
        'direction' => ServiceReview::DIRECTION_CUSTOMER_TO_WORKER,
        'rating' => 5,
        'quality_rating' => 5,
        'communication_rating' => 4,
        'timeliness_rating' => 5,
        'comment' => 'Kerja rapi dan cepat.',
    ])->assertRedirect();

    $this->actingAs($worker)->post(route('service-reviews.store', $serviceRequest), [
        'direction' => ServiceReview::DIRECTION_WORKER_TO_CUSTOMER,
        'rating' => 4,
        'attitude_rating' => 4,
        'communication_rating' => 4,
        'timeliness_rating' => 4,
        'comment' => 'Pelanggan kooperatif.',
    ])->assertRedirect();

    $this->assertDatabaseHas('service_reviews', [
        'service_request_id' => $serviceRequest->id,
        'direction' => ServiceReview::DIRECTION_CUSTOMER_TO_WORKER,
    ]);

    $this->assertDatabaseHas('service_reviews', [
        'service_request_id' => $serviceRequest->id,
        'direction' => ServiceReview::DIRECTION_WORKER_TO_CUSTOMER,
    ]);
});

test('customers can manage saved addresses from profile flow', function () {
    $customer = User::factory()->customer()->create();

    $this->actingAs($customer)->post(route('profile.addresses.store'), [
        'label' => 'Home',
        'recipient_name' => 'Budi',
        'phone_number' => '08123456789',
        'full_address' => 'Jl. Melati No. 5',
        'city' => 'Karawang',
        'postal_code' => '41311',
        'notes' => 'Pagar warna putih',
        'is_primary' => '1',
    ])->assertRedirect(route('profile.edit'));

    $address = $customer->addresses()->firstOrFail();

    $this->actingAs($customer)->patch(route('profile.addresses.update', $address), [
        'label' => 'Office',
        'recipient_name' => 'Budi Santoso',
        'phone_number' => '08120000000',
        'full_address' => 'Jl. Industri No. 10',
        'city' => 'Bekasi',
        'postal_code' => '17111',
        'notes' => 'Lantai 2',
        'is_primary' => '1',
    ])->assertRedirect(route('profile.edit'));

    $this->assertDatabaseHas('user_addresses', [
        'id' => $address->id,
        'label' => 'Office',
        'city' => 'Bekasi',
    ]);

    $this->actingAs($customer)->delete(route('profile.addresses.destroy', $address))
        ->assertRedirect(route('profile.edit'));

    $this->assertDatabaseMissing('user_addresses', [
        'id' => $address->id,
    ]);
});

test('customers can create a midtrans payment session', function () {
    Config::set('services.midtrans.server_key', 'test-server-key');
    Config::set('services.midtrans.client_key', 'test-client-key');

    $customer = User::factory()->customer()->create();
    $address = UserAddress::factory()->create([
        'user_id' => $customer->id,
    ]);
    $workerProfile = WorkerProfile::factory()->create();
    $serviceRequest = ServiceRequest::factory()->create([
        'customer_id' => $customer->id,
        'user_address_id' => $address->id,
        'worker_profile_id' => $workerProfile->id,
        'service_category_id' => $workerProfile->service_category_id,
        'budget_estimate' => 350000,
    ]);

    $this->app->instance(MidtransService::class, new class extends MidtransService {
        public function __construct() {}

        public function createTransaction(ServiceRequest $serviceRequest, string $orderId): array
        {
            return [
                'token' => 'snap-token-test',
                'redirect_url' => 'https://example.test/redirect',
            ];
        }
    });

    $this->actingAs($customer)->postJson(route('payments.create', $serviceRequest))
        ->assertOk()
        ->assertJson([
            'token' => 'snap-token-test',
        ]);

    $this->assertDatabaseHas('payment_transactions', [
        'service_request_id' => $serviceRequest->id,
        'user_id' => $customer->id,
        'status' => PaymentTransaction::STATUS_PENDING,
    ]);
});

test('customers cannot view requests owned by other customers', function () {
    $owner = User::factory()->customer()->create();
    $otherCustomer = User::factory()->customer()->create();
    $serviceRequest = ServiceRequest::factory()->create([
        'customer_id' => $owner->id,
    ]);

    $this->actingAs($otherCustomer)
        ->get(route('service-requests.show', $serviceRequest))
        ->assertForbidden();
});

test('workers can view assigned and open requests but not requests assigned to other workers', function () {
    $worker = User::factory()->worker()->create();
    $workerProfile = WorkerProfile::factory()->create([
        'user_id' => $worker->id,
    ]);

    $assignedRequest = ServiceRequest::factory()->create([
        'worker_profile_id' => $workerProfile->id,
    ]);

    $otherRequest = ServiceRequest::factory()->create();
    $openRequest = ServiceRequest::factory()->create([
        'worker_profile_id' => null,
        'status' => ServiceRequest::STATUS_SUBMITTED,
    ]);

    $this->actingAs($worker)
        ->get(route('service-requests.show', $assignedRequest))
        ->assertSuccessful();

    $this->actingAs($worker)
        ->get(route('service-requests.show', $openRequest))
        ->assertSuccessful();

    $this->actingAs($worker)
        ->get(route('service-requests.show', $otherRequest))
        ->assertForbidden();
});

test('workers can search and claim open service requests without admin assignment', function () {
    $worker = User::factory()->worker()->create();
    $workerProfile = WorkerProfile::factory()->create([
        'user_id' => $worker->id,
    ]);
    $category = ServiceCategory::factory()->create([
        'name' => 'Service AC',
    ]);
    $openRequest = ServiceRequest::factory()->create([
        'service_category_id' => $category->id,
        'title' => 'Cuci AC kamar utama',
        'location' => 'Bandung Utara',
        'worker_profile_id' => null,
        'status' => ServiceRequest::STATUS_SUBMITTED,
    ]);
    $otherOpenRequest = ServiceRequest::factory()->create([
        'title' => 'Perbaikan pagar',
        'worker_profile_id' => null,
        'status' => ServiceRequest::STATUS_SUBMITTED,
    ]);

    $this->actingAs($worker)
        ->get(route('dashboard.worker.open-requests', ['open_request_search' => 'Cuci AC']))
        ->assertSuccessful()
        ->assertSee('Cuci AC kamar utama')
        ->assertDontSee('Perbaikan pagar');

    $this->actingAs($worker)
        ->get(route('dashboard.worker'))
        ->assertSuccessful()
        ->assertDontSee('Cuci AC kamar utama');

    $this->actingAs($worker)
        ->post(route('worker-requests.claim', $openRequest))
        ->assertRedirect(route('service-requests.show', $openRequest));

    $this->assertDatabaseHas('service_requests', [
        'id' => $openRequest->id,
        'worker_profile_id' => $workerProfile->id,
        'status' => ServiceRequest::STATUS_ASSIGNED,
    ]);

    $this->assertDatabaseHas('service_requests', [
        'id' => $otherOpenRequest->id,
        'worker_profile_id' => null,
    ]);
});

test('admins can manage categories and update request status', function () {
    $admin = User::factory()->admin()->create();
    $workerProfile = WorkerProfile::factory()->create();
    $serviceRequest = ServiceRequest::factory()->create([
        'worker_profile_id' => null,
        'status' => ServiceRequest::STATUS_SUBMITTED,
    ]);

    $this->actingAs($admin)->post(route('admin.categories.store'), [
        'name' => 'Plumbing',
        'description' => 'Pipa, kran, dan saluran air.',
        'icon' => 'droplet',
        'is_active' => '1',
    ])->assertRedirect(route('admin.categories.index'));

    $this->actingAs($admin)->put(route('admin.requests.update', $serviceRequest), [
        'worker_profile_id' => $workerProfile->id,
        'status' => ServiceRequest::STATUS_ASSIGNED,
    ])->assertRedirect();

    $this->assertDatabaseHas('service_categories', [
        'name' => 'Plumbing',
    ]);

    $this->assertDatabaseHas('service_requests', [
        'id' => $serviceRequest->id,
        'worker_profile_id' => $workerProfile->id,
        'status' => ServiceRequest::STATUS_ASSIGNED,
    ]);
});
