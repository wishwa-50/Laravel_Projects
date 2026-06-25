<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\BusinessLoan\app\Models\BusinessLoanFacilityDetails;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('business_loan_facility_write_offs', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(BusinessLoanFacilityDetails::class,'facility_id')->constrained('business_loan_facility_details');
            $table->decimal('total_default', 15, 2)->default(0);
            $table->decimal('total_areas_amount', 15, 2)->default(0);
            $table->decimal('write_off_amount', 15, 2)->default(0);
            $table->decimal('interest_balance', 15, 2)->default(0);
            $table->decimal('capital_balance', 15, 2)->default(0);
            $table->decimal('over_payment', 15, 2)->default(0);
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->date('date');
            $table->foreignIdFor(User::class,'request_user')->nullable()->constrained('users');
            $table->foreignIdFor(User::class,'approved_user')->nullable()->constrained('users');
            $table->foreignIdFor(User::class,'reject_user')->nullable()->constrained('users');
            $table->string('write_off_attachment')->nullable();
            $table->text('request_remark')->nullable();
            $table->text('approved_remark')->nullable();
            $table->text('reject_reason')->nullable();
            $table->string('request_ip')->nullable();
            $table->string('approved_ip')->nullable();
            $table->string('reject_ip')->nullable();
            $table->date('request_date')->nullable();
            $table->date('approved_date')->nullable();
            $table->date('reject_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('business_loan_facility_write_offs');
    }
};
