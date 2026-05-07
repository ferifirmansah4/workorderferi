    <?php

    use Illuminate\Database\Migrations\Migration;
    use Illuminate\Database\Schema\Blueprint;
    use Illuminate\Support\Facades\Schema;

    return new class extends Migration
    {
        /**
         * Run the migrations.
         */
        public function up(): void
        {
        Schema::create('laporan', function (Blueprint $table) {
        $table->id();

        $table->unsignedBigInteger('pelanggan_id');
        $table->unsignedBigInteger('teknisi_id');

        $table->unsignedBigInteger('odp_id');

        $table->integer('panjang_kabel');
        $table->string('signal');

        $table->enum('status_pekerjaan', ['selesai','pending','kendala']);

        $table->string('foto')->nullable();     
$table->longText('ttd_pelanggan')->nullable();
$table->longText('ttd_teknisi')->nullable();
$table->double('biaya')->nullable();    
        $table->timestamps();

        $table->foreign('pelanggan_id')->references('id_pelanggan')->on('pelanggan')->onDelete('cascade');
        $table->foreign('teknisi_id')->references('id')->on('teknisi')->onDelete('cascade');
        $table->foreign('odp_id')->references('id')->on('odp')->onDelete('cascade');;
    });
        }

        /**
         * Reverse the migrations.
         */
        public function down(): void
        {
            Schema::dropIfExists('laporan');
        }
    };
