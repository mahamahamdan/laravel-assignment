public function up(): void
{
    Schema::create('activity_updates', function (Blueprint $table) {
        $table->id();
        $table->foreignId('activity_id')->constrained()->onDelete('cascade'); // link to activities table
        $table->foreignId('user_id')->constrained()->onDelete('cascade');     // who updated
        $table->string('status');                                             // Done / Pending
        $table->text('remark')->nullable();                                   // optional remark
        $table->timestamps();                                                 // time of update
    });
}
