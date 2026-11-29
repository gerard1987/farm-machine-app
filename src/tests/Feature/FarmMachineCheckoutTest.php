<?php

use App\Enums\PaymentStatus;
use App\Models\FarmMachine;
use App\Models\ProductBox;
use App\Models\Transaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Send the same session cookie with every request, like a browser does, so all requests share one session id.
    $this->sessionId = Str::random(40);
    $this->withCookie(config('session.cookie'), $this->sessionId);

    $this->productBox = ProductBox::factory()->for(FarmMachine::factory())->filled()->create();
});

test('paying for a product stores a received transaction for the stock item and the session', function () {
    $this->post(route('farm-machine.pay'), ['product_box_id' => $this->productBox->id])
        ->assertSessionHasNoErrors();

    $transaction = Transaction::sole();

    expect($transaction->stock_id)->toBe($this->productBox->stock_id)
        ->and($transaction->session_id)->toBe($this->sessionId)
        ->and($transaction->payment_status)->toBe(PaymentStatus::Received);
});

test('a product can not be paid for twice in the same session', function () {
    $this->post(route('farm-machine.pay'), ['product_box_id' => $this->productBox->id]);

    $this->post(route('farm-machine.pay'), ['product_box_id' => $this->productBox->id])
        ->assertSessionHasErrors('product_box_id');

    expect(Transaction::count())->toBe(1);
});

test('a product paid for in another session can not be paid for again', function () {
    Transaction::factory()->received()->create([
        'stock_id' => $this->productBox->stock_id,
        'session_id' => Str::random(40),
    ]);

    $this->post(route('farm-machine.pay'), ['product_box_id' => $this->productBox->id])
        ->assertSessionHasErrors('product_box_id');

    expect(Transaction::where('session_id', $this->sessionId)->exists())->toBeFalse();
});

test('a product can be paid for when another session has only an open transaction for it', function () {
    Transaction::factory()->create([
        'stock_id' => $this->productBox->stock_id,
        'session_id' => Str::random(40),
    ]);

    $this->post(route('farm-machine.pay'), ['product_box_id' => $this->productBox->id])
        ->assertSessionHasNoErrors();

    expect(Transaction::where('session_id', $this->sessionId)->sole()->payment_status)->toBe(PaymentStatus::Received);
});

test('a paid product can be taken out of its box', function () {
    $stock = $this->productBox->stock;

    $this->post(route('farm-machine.pay'), ['product_box_id' => $this->productBox->id]);
    $this->post(route('farm-machine.take-out'), ['product_box_id' => $this->productBox->id])
        ->assertSessionHasNoErrors();

    expect($this->productBox->refresh()->stock_id)->toBeNull()
        ->and($stock->refresh()->sold_at)->not->toBeNull()
        ->and(Transaction::sole()->payment_status)->toBe(PaymentStatus::Received);
});

test('a product can not be taken out without paying', function () {
    $this->post(route('farm-machine.take-out'), ['product_box_id' => $this->productBox->id])
        ->assertSessionHasErrors('product_box_id');

    expect($this->productBox->refresh()->stock_id)->not->toBeNull();
});

test('a product paid for in another session can not be taken out', function () {
    Transaction::factory()->received()->create([
        'stock_id' => $this->productBox->stock_id,
        'session_id' => Str::random(40),
    ]);

    $this->post(route('farm-machine.take-out'), ['product_box_id' => $this->productBox->id])
        ->assertSessionHasErrors('product_box_id');

    expect($this->productBox->refresh()->stock_id)->not->toBeNull();
});
