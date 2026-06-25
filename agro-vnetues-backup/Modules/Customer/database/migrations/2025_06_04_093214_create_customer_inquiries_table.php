<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Admin\app\Models\Branch;
use Modules\Admin\app\Models\Titles;
use Modules\GroupLoan\app\Models\GroupLoanCenter;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('customer_inquiries', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Branch::class)->constrained();
            $table->foreignIdFor(Titles::class)->constrained();
            $table->foreignIdFor(GroupLoanCenter::class,'center_id')->nullable()->constrained('group_loan_centers');
            $table->string('full_name');
            $table->string('nic')->unique();
            $table->enum('gender',['male','female','other']);
            $table->enum('marital_status',['single','married','unmarried','widowed','divorced','separated']);
            $table->string('mobile_no');
            $table->string('image')->nullable();
            $table->string('pdf_file')->nullable();
            $table->longText('residential_address');
            $table->enum('status',['pending','approved','rejected'])->default('pending');
            $table->boolean('taken_customer')->default(false);
            $table->enum('inquiry_type',['business', 'micro']);
            $table->boolean('is_customer')->default(false);
            $table->boolean('facility_ststus')->default(false);
            $table->date('inquiry_date')->default(now());
            $table->decimal('request_facility_amount', 15, 2)->default(0.00);
            $table->decimal('approved_facility_amount', 15, 2)->default(0.00);
            $table->foreignIdFor(User::class,'created_by')->constrained('users');
            $table->foreignIdFor(User::class,'approved_by')->nullable()->constrained('users');
            $table->date('approved_date')->nullable();
            $table->foreignIdFor(User::class,'rejected_by')->nullable()->constrained('users');
            $table->string('rejected_reason')->nullable();
            $table->date('rejected_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_inquiries');
    }
};
