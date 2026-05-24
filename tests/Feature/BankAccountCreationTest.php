<?php

namespace Tests\Feature;

use App\Models\BankAccount;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BankAccountCreationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test successful bank account creation
     */
    public function test_create_bank_account_successfully()
    {
        $response = $this->post(route('bank-accounts.store'), [
            'full_name' => 'Nguyễn Văn A',
            'account_number' => '1234567890',
            'email' => 'nguyenvana@example.com',
            'phone' => '0912345678',
            'balance' => 1000000,
        ]);

        $response->assertRedirect(route('bank-accounts.create'));
        $response->assertSessionHas('success', 'Tài khoản đã lưu thành công.');
        
        $this->assertDatabaseHas('bank_accounts', [
            'full_name' => 'Nguyễn Văn A',
            'account_number' => '1234567890',
            'email' => 'nguyenvana@example.com',
        ]);
    }

    /**
     * Test validation: required fields
     */
    public function test_validation_required_fields()
    {
        $response = $this->post(route('bank-accounts.store'), [
            'full_name' => '',
            'account_number' => '',
            'email' => '',
            'phone' => '',
        ]);

        $response->assertSessionHasErrors(['full_name', 'account_number', 'email', 'phone']);
    }

    /**
     * Test validation: account number must be 10 digits
     */
    public function test_account_number_must_be_10_digits()
    {
        $response = $this->post(route('bank-accounts.store'), [
            'full_name' => 'Nguyễn Văn A',
            'account_number' => '123456789',  // Only 9 digits
            'email' => 'nguyenvana@example.com',
            'phone' => '0912345678',
        ]);

        $response->assertSessionHasErrors('account_number');
    }

    /**
     * Test validation: email must be unique
     */
    public function test_email_must_be_unique()
    {
        BankAccount::factory()->create(['email' => 'existing@example.com']);

        $response = $this->post(route('bank-accounts.store'), [
            'full_name' => 'Nguyễn Văn B',
            'account_number' => '9876543210',
            'email' => 'existing@example.com',
            'phone' => '0987654321',
        ]);

        $response->assertSessionHasErrors('email');
    }

    /**
     * Test validation: account number must be unique
     */
    public function test_account_number_must_be_unique()
    {
        BankAccount::factory()->create(['account_number' => '1234567890']);

        $response = $this->post(route('bank-accounts.store'), [
            'full_name' => 'Nguyễn Văn B',
            'account_number' => '1234567890',
            'email' => 'nguyenvana@example.com',
            'phone' => '0987654321',
        ]);

        $response->assertSessionHasErrors('account_number');
    }

    /**
     * Test validation: balance must be numeric and >= 0
     */
    public function test_balance_must_be_numeric_and_positive()
    {
        $response = $this->post(route('bank-accounts.store'), [
            'full_name' => 'Nguyễn Văn A',
            'account_number' => '1234567890',
            'email' => 'nguyenvana@example.com',
            'phone' => '0912345678',
            'balance' => -1000,  // Negative balance
        ]);

        $response->assertSessionHasErrors('balance');
    }

    /**
     * Test validation: invalid email format
     */
    public function test_email_format_must_be_valid()
    {
        $response = $this->post(route('bank-accounts.store'), [
            'full_name' => 'Nguyễn Văn A',
            'account_number' => '1234567890',
            'email' => 'invalid-email',
            'phone' => '0912345678',
        ]);

        $response->assertSessionHasErrors('email');
    }
}
