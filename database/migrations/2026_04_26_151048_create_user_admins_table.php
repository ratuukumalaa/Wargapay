public function up()
{
    Schema::create('user_admin', function (Blueprint $table) {
        $table->id();
        $table->string('nama_admin');
        $table->string('email')->unique();
        $table->string('username')->unique();
        $table->string('password');
        $table->timestamps();
    });
}