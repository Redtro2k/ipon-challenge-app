<?php

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(User::class)->constrained();
            $table->foreignIdFor(Category::class)->constrained();
            $table->string('lender');
            $table->decimal('principal_amount', 12, 2);
            $table->decimal('interest_amount', 12, 2)->nullable();
            $table->enum('status', ['incomplete', 'completed'])->default('incomplete');
            $table->enum('payment_frequency', ['monthly', 'yearly'])->default('monthly');
            $table->date('start_date');
            $table->date('due_date');
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
