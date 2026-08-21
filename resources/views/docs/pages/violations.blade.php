<div class="space-y-8">

    <!-- Section 1 -->
    <section class="space-y-4">
        <h2 id="pencatatan-pelanggaran" class="text-lg font-bold text-gray-900 tracking-tight">1. Pencatatan Pelanggaran Siswa</h2>
        <p>
            Modul <strong>Kedisiplinan &amp; Pelanggaran</strong> adalah fitur inti Disiplin.in untuk mencatat setiap pelanggaran tata tertib yang dilakukan oleh siswa secara transparan, akurat, dan langsung terakumulasi dengan sistem poin sekolah.
        </p>
        <p>
            Guru piket, wali kelas, guru mata pelajaran, dan staf BK berhak mencatat pelanggaran melalui menu <strong>Pelanggaran &gt; Catat Pelanggaran</strong> di dasbor mereka.
        </p>
    </section>

    <!-- Section 2 -->
    <section class="space-y-4">
        <h2 id="sistem-poin-tata-tertib" class="text-lg font-bold text-gray-900 tracking-tight">2. Sistem Poin &amp; Kategori Pelanggaran</h2>
        <p>
            Setiap tindakan pelanggaran dikelompokkan berdasarkan kategori bobot poin yang telah ditetapkan oleh sekolah:
        </p>

        <div class="overflow-x-auto border border-gray-100 rounded-2xl my-4">
            <table class="w-full text-left border-collapse text-[13px]">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100 text-gray-400 uppercase font-black tracking-wider">
                        <th class="py-3 px-4">Tingkat Kategori</th>
                        <th class="py-3 px-4">Rentang Poin</th>
                        <th class="py-3 px-4">Contoh Pelanggaran</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 font-medium text-gray-600">
                    <tr>
                        <td class="py-3.5 px-4 font-black text-green-700">Ringan</td>
                        <td class="py-3.5 px-4"><span class="bg-green-50 text-green-700 px-2 py-0.5 rounded font-bold">5 - 10 Poin</span></td>
                        <td class="py-3.5 px-4">Terlambat masuk kelas, tidak memakai atribut lengkap, membuang sampah sembarangan.</td>
                    </tr>
                    <tr>
                        <td class="py-3.5 px-4 font-black text-orange-600">Sedang</td>
                        <td class="py-3.5 px-4"><span class="bg-orange-50 text-orange-600 px-2 py-0.5 rounded font-bold">15 - 25 Poin</span></td>
                        <td class="py-3.5 px-4">Bolos jam pelajaran, tidur saat pelajaran berlangsung, membawa alat rias berlebih.</td>
                    </tr>
                    <tr>
                        <td class="py-3.5 px-4 font-black text-red-600">Berat</td>
                        <td class="py-3.5 px-4"><span class="bg-red-50 text-red-600 px-2 py-0.5 rounded font-bold">30 - 50 Poin</span></td>
                        <td class="py-3.5 px-4">Merokok di lingkungan sekolah, berkelahi, merusak fasilitas publik sekolah.</td>
                    </tr>
                    <tr>
                        <td class="py-3.5 px-4 font-black text-purple-700">Sangat Berat</td>
                        <td class="py-3.5 px-4"><span class="bg-purple-50 text-purple-700 px-2 py-0.5 rounded font-bold">75 - 100 Poin</span></td>
                        <td class="py-3.5 px-4">Membawa senjata tajam, obat-obatan terlarang, tindakan kriminal/pencurian.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Section 3 -->
    <section class="space-y-4">
        <h2 id="batas-poin-sanksi" class="text-lg font-bold text-gray-900 tracking-tight">3. Batas Poin &amp; Proses Pembinaan (Surat Peringatan)</h2>
        <p>
            Sistem secara otomatis mengawasi akumulasi poin siswa pada tahun ajaran aktif. Ketika poin mencapai batas tertentu, sistem memicu peringatan pembinaan:
        </p>

        <ul class="space-y-3 my-4">
            <li class="p-3.5 rounded-xl bg-gray-50 border border-gray-100 flex items-start gap-3">
                <span class="w-6 h-6 rounded-lg bg-orange-100 text-orange-700 font-black text-xs flex items-center justify-center shrink-0 mt-0.5">SP1</span>
                <div>
                <strong class="text-[13px] font-bold text-gray-800">Surat Peringatan 1 (Akumulasi 25 Poin)</strong>
                    <p class="text-[13px] text-gray-600 mt-0.5">Peringatan tertulis pertama dan pemanggilan siswa oleh guru Wali Kelas untuk pembinaan rutin.</p>
                </div>
            </li>
            <li class="p-3.5 rounded-xl bg-gray-50 border border-gray-100 flex items-start gap-3">
                <span class="font-bold text-xs uppercase tracking-wider">SP2</span>
                <div>
                <strong class="text-[13px] font-bold text-gray-800">Surat Peringatan 2 (Akumulasi 50 Poin)</strong>
                    <p class="text-[13px] text-gray-600 mt-0.5">Pemanggilan resmi Orang Tua / Wali ke sekolah untuk mediasi bersama tim Bimbingan Konseling (BK).</p>
                </div>
            </li>
            <li class="p-3.5 rounded-xl bg-gray-50 border border-gray-100 flex items-start gap-3">
                <span class="font-bold text-xs uppercase tracking-wider">SP3</span>
                <div>
                    <strong class="text-[13px] font-bold text-gray-800">Surat Peringatan 3 &amp; Skorsing (Akumulasi 75 - 100 Poin)</strong>
                    <p class="text-[13px] text-gray-600 mt-0.5">Pembinaan skorsing sementara atau pengembalian siswa kepada orang tua sesuai keputusan dewan guru.</p>
                </div>
            </li>
        </ul>

        <!-- Alert Warning -->
        <div class="p-4 rounded-2xl bg-orange-50/80 border-l-4 border-orange-500 text-orange-900 my-6">
            <div class="flex items-center gap-2 font-black text-xs uppercase tracking-wider mb-1">
                <svg class="w-4 h-4 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <span>Transparansi Pembinaan</span>
            </div>
                <span class="text-[13px] font-medium leading-relaxed">
                Setiap rekam pelanggaran dan status Surat Peringatan (SP) dapat dipantau langsung oleh siswa dan orang tua di portal publik agar bimbingan dapat dilakukan dari rumah secara sinergis.
            </p>
        </div>
    </section>

</div>
