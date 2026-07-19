<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Azza Invitation - Jasa Undangan Digital Premium</title>
    @vite('resources/css/app.css')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,600;1,400&display=swap"
        rel="stylesheet">
    <style>
        .font-serif {
            font-family: 'Playfair Display', Georgia, serif;
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-900 font-sans antialiased scroll-smooth">

    <!-- MAIN DASHBOARD WRAPPER -->
    <div id="dashboard-layout" class="block">
        <!-- NAVIGATION BAR -->
        <header class="sticky top-0 z-40 bg-white/90 backdrop-blur-md border-b border-slate-200/60">
            <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
                <a href="#" class="text-2xl font-bold tracking-tight text-rose-600 font-serif">Azza<span
                        class="text-slate-800 font-sans font-semibold text-xl">Invitation</span></a>

                <nav class="hidden md:flex items-center space-x-6 font-medium text-slate-600">
                    <a href="#home" class="hover:text-rose-600 transition">Beranda</a>
                    <a href="#fitur" class="hover:text-rose-600 transition">Fitur</a>
                    <a href="#sistem" class="hover:text-rose-600 transition">Dashboard Editor</a>

                    <div class="h-5 w-px bg-slate-200 mx-2"></div>

                    <div class="flex items-center space-x-6">
                        <a href="#sistem" class="text-rose-600 font-semibold transition flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            Dashboard Anda (Aktif)
                        </a>
                        <button
                            class="border border-slate-300 hover:border-slate-400 text-slate-700 px-4 py-2 rounded-full text-sm font-medium transition cursor-pointer">Keluar</button>
                    </div>
                </nav>
            </div>
        </header>

        <!-- HERO SECTION -->
        <section id="home" class="relative overflow-hidden py-16 bg-gradient-to-b from-rose-50/50 to-white">
            <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="space-y-6 text-center lg:text-left">
                    <div
                        class="inline-flex items-center gap-2 bg-rose-50 border border-rose-100 text-rose-700 px-4 py-1.5 rounded-full text-sm font-medium">
                        🎀 Kelola & Susun Momen Bahagia Anda Secara Mandiri
                    </div>
                    <h1 class="text-4xl md:text-6xl font-bold tracking-tight text-slate-900 font-serif">
                        Buat Undangan Digital <span class="text-rose-600 italic font-normal">Premium</span>
                    </h1>
                    <p class="text-slate-600 text-lg">Sesuaikan konten, unggah media, lakukan pembayaran instan, dan
                        tinjau hasil publikasi secara langsung.</p>
                    <div class="pt-2">
                        <a href="#sistem"
                            class="bg-rose-600 hover:bg-rose-700 text-white font-semibold px-8 py-4 rounded-xl shadow-lg shadow-rose-600/20 transition-all inline-block">Menuju
                            Dashboard Editor</a>
                    </div>
                </div>

                <!-- Quick Phone Mockup -->
                <div class="flex justify-center lg:justify-end">
                    <div
                        class="relative w-72 h-[540px] bg-slate-900 rounded-[40px] p-3 shadow-2xl border-4 border-slate-800">
                        <div id="live-preview-screen"
                            class="w-full h-full rounded-[32px] overflow-hidden bg-white relative transition-all duration-500 flex flex-col justify-between p-6 text-center">
                            <img id="preview-image"
                                src="https://images.unsplash.com/photo-1607190074257-dd4b7af0309f?auto=format&fit=crop&w=400&q=80"
                                class="absolute inset-0 w-full h-full object-cover opacity-20" alt="Wedding">
                            <div class="relative z-10 space-y-2 my-auto">
                                <span id="preview-label"
                                    class="text-[10px] font-semibold tracking-widest uppercase text-amber-600 block">The
                                    Wedding Of</span>
                                <h4 id="preview-names" class="font-serif text-2xl text-slate-800">Syafira & Raditya</h4>
                                <div id="preview-date-box"
                                    class="border-y border-rose-100 py-1.5 text-[11px] text-slate-500 font-medium">
                                    MINGGU, 25 OKTOBER 2026</div>
                            </div>
                            <div class="relative z-10 w-full">
                                <button id="btn-quick-review"
                                    class="w-full py-2.5 bg-rose-600 text-white rounded-xl text-xs font-semibold cursor-pointer shadow-md shadow-rose-600/20 hover:bg-rose-700 transition">Buka
                                    Preview Undangan</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- DASHBOARD EDITOR SECTION -->
        <section id="sistem" class="py-20 bg-slate-900 text-white">
            <div class="max-w-7xl mx-auto px-6">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">

                    <!-- FORM PANEL (2/3) -->
                    <div
                        class="lg:col-span-2 bg-slate-800 border border-slate-700 rounded-3xl p-6 md:p-8 space-y-6 shadow-xl">
                        <div class="flex items-center justify-between border-b border-slate-700 pb-4">
                            <div>
                                <h3 class="text-lg font-bold text-white">Formulir Konten Utama</h3>
                                <p class="text-xs text-slate-400">Sesuaikan data pernikahan Anda di bawah ini.</p>
                            </div>
                            <span
                                class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-[11px] font-semibold px-2.5 py-1 rounded-full flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> Live Sync Aktif
                            </span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="text-xs font-semibold text-slate-300 block mb-2">Nama Panggilan Mempelai
                                    Wanita</label>
                                <input type="text" id="input-wanita" value="Syafira"
                                    class="w-full bg-slate-950 border border-slate-700 focus:border-rose-500 rounded-xl p-3 text-sm text-white focus:outline-none transition">
                            </div>
                            <div>
                                <label class="text-xs font-semibold text-slate-300 block mb-2">Nama Panggilan Mempelai
                                    Pria</label>
                                <input type="text" id="input-pria" value="Raditya"
                                    class="w-full bg-slate-950 border border-slate-700 focus:border-rose-500 rounded-xl p-3 text-sm text-white focus:outline-none transition">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="text-xs font-semibold text-slate-300 block mb-2">Tanggal Akad /
                                    Resepsi</label>
                                <input type="text" id="input-tanggal" value="MINGGU, 25 OKTOBER 2026"
                                    class="w-full bg-slate-950 border border-slate-700 focus:border-rose-500 rounded-xl p-3 text-sm text-white focus:outline-none transition">
                            </div>
                            <div>
                                <label class="text-xs font-semibold text-slate-300 block mb-2">Musik Latar (Pilihan
                                    Cepat)</label>
                                <select id="select-musik"
                                    class="w-full bg-slate-950 border border-slate-700 focus:border-rose-500 rounded-xl p-3 text-sm text-white focus:outline-none transition">
                                    <option value="A Thousand Years - Christina Perri">A Thousand Years - Christina
                                        Perri</option>
                                    <option value="Perfect - Ed Sheeran">Perfect - Ed Sheeran</option>
                                    <option value="Until I Found You - Stephen Sanchez">Until I Found You - Stephen
                                        Sanchez</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="text-xs font-semibold text-slate-300 block mb-2">📸 Upload Foto
                                    Utama</label>
                                <input type="file" id="input-foto-kustom" accept="image/*"
                                    class="w-full text-xs text-slate-400 bg-slate-950 border border-slate-700 rounded-xl p-2.5 file:mr-3 file:py-1 file:px-2 file:rounded-md file:border-0 file:bg-rose-600 file:text-white file:font-semibold cursor-pointer">
                            </div>
                            <div>
                                <label class="text-xs font-semibold text-slate-300 block mb-2">🎵 Upload Musik Pribadi
                                    (.mp3)</label>
                                <input type="file" id="input-musik-kustom" accept="audio/mp3"
                                    class="w-full text-xs text-slate-400 bg-slate-950 border border-slate-700 rounded-xl p-2.5 file:mr-3 file:py-1 file:px-2 file:rounded-md file:border-0 file:bg-rose-600 file:text-white file:font-semibold cursor-pointer">
                            </div>
                        </div>

                        <div>
                            <label class="text-xs font-semibold text-slate-300 block mb-2">Ganti Tema Visual
                                Instan</label>
                            <div class="grid grid-cols-3 gap-3">
                                <button id="theme-btn-rustic"
                                    class="p-3 rounded-xl border-2 border-rose-500 bg-slate-950 text-left text-xs cursor-pointer">
                                    <span class="font-bold block text-white">Warm Rustic</span>
                                    <span class="text-slate-500 text-[10px]">Cokelat Estetik</span>
                                </button>
                                <button id="theme-btn-minimalist"
                                    class="p-3 rounded-xl border border-slate-700 bg-slate-950 text-left text-xs cursor-pointer">
                                    <span class="font-bold block text-white">Clean Floral</span>
                                    <span class="text-slate-500 text-[10px]">Putih Minimalis</span>
                                </button>
                                <button id="theme-btn-luxury"
                                    class="p-3 rounded-xl border border-slate-700 bg-slate-950 text-left text-xs cursor-pointer">
                                    <span class="font-bold block text-white">Royal Navy</span>
                                    <span class="text-slate-500 text-[10px]">Biru Emas Mewah</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- BILLING & DYNAMIC REVIEW PANEL (1/3) -->
                    <div class="bg-slate-800 border border-slate-700 rounded-3xl p-6 space-y-4 shadow-xl">
                        <h4 class="text-sm font-bold tracking-wider uppercase text-slate-400">Informasi Billing Sistem
                        </h4>

                        <div class="bg-slate-950 border border-slate-900 p-4 rounded-xl space-y-3">
                            <div class="flex justify-between text-xs items-center">
                                <span>Status Paket</span>
                                <span id="label-billing-status"
                                    class="text-amber-500 font-bold bg-amber-500/10 px-2.5 py-1 rounded-md border border-amber-500/20">Menunggu
                                    Pembayaran</span>
                            </div>
                            <div class="flex justify-between text-xs text-slate-400">
                                <span>Masa Aktif</span>
                                <span id="label-billing-expiry">Belum Berjalan</span>
                            </div>
                        </div>

                        <p id="text-billing-desc" class="text-xs text-slate-400 leading-relaxed">Selesaikan invoice
                            pembayaran paket premium Anda untuk mengaktifkan fitur domain publik penuh.</p>

                        <div id="container-billing-actions" class="space-y-3 pt-2">
                            <button id="btn-trigger-payment"
                                class="w-full py-3 bg-gradient-to-r from-amber-500 to-rose-600 hover:from-amber-600 hover:to-rose-700 text-white font-bold rounded-xl text-xs transition cursor-pointer flex items-center justify-center gap-1.5">
                                💳 Selesaikan Pembayaran Sekarang
                            </button>
                            <button id="btn-disabled-review"
                                class="w-full py-3 bg-slate-700 text-slate-400 font-semibold rounded-xl text-xs opacity-50 cursor-not-allowed text-center block">
                                🔒 Hasil Review Undangan (Menunggu Pembayaran)
                            </button>
                        </div>
                    </div>

                </div>
            </div>
        </section>
    </div>

    <!-- GATEWAY SIMULATION MODAL -->
    <div id="payment-modal"
        class="fixed inset-0 z-50 hidden flex items-center justify-center bg-slate-950/70 backdrop-blur-sm p-4">
        <div class="bg-white rounded-2xl p-6 max-w-sm w-full text-center space-y-4 border border-slate-200 shadow-2xl">
            <h3 class="text-lg font-bold text-slate-900">Gerbang Pembayaran Otomatis</h3>
            <div
                class="bg-slate-50 p-4 rounded-xl border border-slate-200 flex flex-col items-center justify-center space-y-2">
                <span class="text-xs font-bold text-slate-700">TOTAL INVOICE: <span class="text-rose-600 text-sm">Rp
                        99.000</span></span>
                <div
                    class="w-36 h-36 bg-white border-2 border-slate-200 rounded-lg flex items-center justify-center font-bold text-slate-400 text-xs shadow-inner">
                    [ Simulasi QRIS ]</div>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <button id="btn-close-payment"
                    class="py-2.5 border border-slate-300 text-slate-700 rounded-xl text-xs font-semibold hover:bg-slate-50 cursor-pointer">Batal</button>
                <button id="btn-simulate-success"
                    class="py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold shadow-md cursor-pointer">Konfirmasi
                    Bayar</button>
            </div>
        </div>
    </div>

    <!-- FULL PAGE REAL INVITATION REVIEW FEATURE -->
    <div id="full-page-review-mode" class="hidden fixed inset-0 z-50 bg-white overflow-y-auto">
        <!-- Sticky Control Bar Header inside Review Mode -->
        <div class="sticky top-0 z-50 bg-slate-900 text-white px-6 py-4 flex items-center justify-between shadow-md">
            <div class="flex items-center space-x-3">
                <span
                    class="bg-emerald-500 text-white text-[10px] font-bold px-2 py-0.5 rounded uppercase tracking-wider">Mode
                    Preview</span>
                <h4 class="text-sm font-medium text-slate-300 hidden sm:block">Hasil Tampilan Akhir Undangan Anda</h4>
            </div>
            <button id="btn-exit-review"
                class="bg-rose-600 hover:bg-rose-700 text-white font-bold px-4 py-2 rounded-lg text-xs transition cursor-pointer flex items-center gap-1">
                ⬅️ Kembali ke Dashboard
            </button>
        </div>

        <!-- Premium Template View Wrapper -->
        <div id="review-template-container"
            class="min-h-screen flex flex-col items-center justify-center transition-all duration-700">
            <!-- Cover / Hero Section of Wedding -->
            <div
                class="w-full max-w-4xl mx-auto px-6 py-20 text-center space-y-8 flex flex-col items-center justify-center min-h-[85vh]">
                <div id="review-badge"
                    class="text-xs font-semibold tracking-widest uppercase px-3 py-1 rounded-full border">THE WEDDING OF
                </div>

                <h1 id="review-display-names" class="text-5xl md:text-7xl font-serif tracking-wide my-4"></h1>

                <!-- Dynamic Hero Feature Image Area -->
                <div
                    class="w-full max-w-md h-72 md:h-96 rounded-2xl overflow-hidden shadow-2xl my-4 border-4 bg-slate-100 border-white relative">
                    <img id="review-display-image" src="" class="w-full h-full object-cover" alt="Mempelai Cover">
                </div>

                <div id="review-display-date-box"
                    class="border-y py-4 px-8 text-sm md:text-base font-medium tracking-widest uppercase max-w-md mx-auto">
                </div>

                <p class="text-sm italic opacity-70 max-w-md mx-auto">"Dan di antara tanda-tanda kekuasaan-Nya ialah Dia
                    menciptakan untukmu isteri-isteri dari jenismu sendiri, supaya kamu cenderung dan merasa tenteram
                    kepadanya."</p>

                <!-- Music Player Widget Mockup -->
                <div
                    class="inline-flex items-center gap-3 bg-black/5 backdrop-blur px-5 py-2.5 rounded-full text-xs font-medium border border-black/10">
                    <span class="animate-spin text-rose-600">🎵</span>
                    <span>Music Active: <span id="review-display-music" class="font-bold"></span></span>
                </div>
            </div>
        </div>
    </div>

    <!-- APPLICATION SCRIPTS -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Core State
            let config = {
                isPaid: false,
                theme: 'rustic',
                wanita: 'Syafira',
                pria: 'Raditya',
                tanggal: 'MINGGU, 25 OKTOBER 2026',
                musik: 'A Thousand Years - Christina Perri',
                imageSrc: null
            };

            // Preset Themes Style Mapping
            const themes = {
                rustic: {
                    bg: 'bg-stone-100 text-stone-800',
                    badge: 'border-stone-400 text-amber-800 bg-amber-50',
                    dateBox: 'border-stone-300 text-stone-700 font-serif',
                    fallbackImg: 'https://images.unsplash.com/photo-1607190074257-dd4b7af0309f?auto=format&fit=crop&w=800&q=80'
                },
                minimalist: {
                    bg: 'bg-white text-zinc-900',
                    badge: 'border-zinc-200 text-zinc-500 bg-zinc-50',
                    dateBox: 'border-zinc-200 text-zinc-800 font-sans',
                    fallbackImg: 'https://images.unsplash.com/photo-1511285560929-80b456fea0bc?auto=format&fit=crop&w=800&q=80'
                },
                luxury: {
                    bg: 'bg-slate-950 text-amber-100 selection:bg-amber-500/20',
                    badge: 'border-amber-500/30 text-amber-400 bg-amber-950/40',
                    dateBox: 'border-amber-500/40 text-amber-200 font-serif',
                    fallbackImg: 'https://images.unsplash.com/photo-1522673607200-164d1b6ce486?auto=format&fit=crop&w=800&q=80'
                }
            };

            // Elements
            const dashboardLayout = document.getElementById('dashboard-layout');
            const fullPageReviewMode = document.getElementById('full-page-review-mode');
            const paymentModal = document.getElementById('payment-modal');

            // Form Inputs
            const inputWanita = document.getElementById('input-wanita');
            const inputPria = document.getElementById('input-pria');
            const inputTanggal = document.getElementById('input-tanggal');
            const selectMusik = document.getElementById('select-musik');
            const inputFotoKustom = document.getElementById('input-foto-kustom');
            const inputMusikKustom = document.getElementById('input-musik-kustom');

            // Mockup Elements
            const previewNames = document.getElementById('preview-names');
            const previewDateBox = document.getElementById('preview-date-box');
            const previewImage = document.getElementById('preview-image');

            // Render Function for Live Sync Mockup
            const syncMockup = () => {
                previewNames.innerText = `${config.wanita} & ${config.pria}`;
                previewDateBox.innerText = config.tanggal;
                if (config.imageSrc) {
                    previewImage.src = config.imageSrc;
                    previewImage.classList.remove('opacity-20');
                } else {
                    previewImage.src = themes[config.theme].fallbackImg;
                }
            };

            // Open Full Screen Review System
            const launchFullReview = () => {
                const style = themes[config.theme];

                // Inject Data
                document.getElementById('review-display-names').innerText = `${config.wanita} & ${config.pria}`;
                document.getElementById('review-display-date-box').innerText = config.tanggal;
                document.getElementById('review-display-music').innerText = config.musik;
                document.getElementById('review-display-image').src = config.imageSrc ? config.imageSrc : style.fallbackImg;

                // Inject Theme Framework
                document.getElementById('review-template-container').className = `min-h-screen flex flex-col items-center justify-center transition-all duration-700 ${style.bg}`;
                document.getElementById('review-badge').className = `text-xs font-semibold tracking-widest uppercase px-4 py-1.5 rounded-full border ${style.badge}`;
                document.getElementById('review-display-date-box').className = `border-y py-4 px-8 text-sm md:text-base font-medium tracking-widest uppercase max-w-md mx-auto ${style.dateBox}`;

                // Toggle Layout visibility
                dashboardLayout.classList.add('hidden');
                fullPageReviewMode.classList.remove('hidden');
                window.scrollTo(0, 0);
            };

            // Close Full Screen Review System
            document.getElementById('btn-exit-review').addEventListener('click', () => {
                fullPageReviewMode.classList.add('hidden');
                dashboardLayout.classList.remove('hidden');
            });

            // Billing System State Refresher
            const updateBillingPanel = () => {
                if (config.isPaid) {
                    const statusLabel = document.getElementById('label-billing-status');
                    statusLabel.innerText = "Aktif (Lunas)";
                    statusLabel.className = "text-emerald-500 font-bold bg-emerald-500/10 px-2.5 py-1 rounded-md border border-emerald-500/20";
                    document.getElementById('label-billing-expiry').innerText = "Berlaku Selamanya";
                    document.getElementById('text-billing-desc').innerText = "Verifikasi sukses! Modul review undangan penuh Anda kini dapat diakses tanpa batasan sistem.";

                    document.getElementById('container-billing-actions').innerHTML = `
                        <button id="btn-open-review" class="w-full py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-xs transition shadow-lg cursor-pointer flex items-center justify-center gap-1.5">
                            🌐 Buka Hasil Review Undangan Premium
                        </button>
                    `;
                    document.getElementById('btn-open-review').addEventListener('click', launchFullReview);
                }
            };

            // Event Listeners for Live Form Syncing
            inputWanita.addEventListener('input', (e) => { config.wanita = e.target.value; syncMockup(); });
            inputPria.addEventListener('input', (e) => { config.pria = e.target.value; syncMockup(); });
            inputTanggal.addEventListener('input', (e) => { config.tanggal = e.target.value; syncMockup(); });
            selectMusik.addEventListener('change', (e) => { config.musik = e.target.value; inputMusikKustom.value = ''; });

            inputFotoKustom.addEventListener('change', (e) => {
                const file = e.target.files[0];
                if (file) {
                    config.imageSrc = URL.createObjectURL(file);
                    syncMockup();
                }
            });

            inputMusikKustom.addEventListener('change', (e) => {
                const file = e.target.files[0];
                if (file) config.musik = file.name;
            });

            // Theme Event Handlers
            const switchTheme = (targetTheme) => {
                config.theme = targetTheme;
                syncMockup();
                ['rustic', 'minimalist', 'luxury'].forEach(t => {
                    document.getElementById(`theme-btn-${t}`).className = `p-3 rounded-xl border ${t === targetTheme ? 'border-2 border-rose-500' : 'border-slate-700'} bg-slate-950 text-left text-xs cursor-pointer`;
                });
            };
            document.getElementById('theme-btn-rustic').addEventListener('click', () => switchTheme('rustic'));
            document.getElementById('theme-btn-minimalist').addEventListener('click', () => switchTheme('minimalist'));
            document.getElementById('theme-btn-luxury').addEventListener('click', () => switchTheme('luxury'));

            // Modal Interactions
            document.getElementById('btn-trigger-payment').addEventListener('click', () => paymentModal.classList.remove('hidden'));
            document.getElementById('btn-close-payment').addEventListener('click', () => paymentModal.classList.add('hidden'));

            document.getElementById('btn-simulate-success').addEventListener('click', () => {
                paymentModal.classList.add('hidden');
                config.isPaid = true;
                updateBillingPanel();
            });

            // Quick Preview from Mobile Mockup Trigger
            document.getElementById('btn-quick-review').addEventListener('click', launchFullReview);
        });
    </script>
</body>

</html>