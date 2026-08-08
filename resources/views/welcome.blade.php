<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BookVerse — Digital Bookstore & Instant Payment</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,400&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        serif: ['"Playfair Display"', 'serif'],
                    },
                    colors: {
                        brand: {
                            50: '#f0f7ff',
                            100: '#e0effe',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            900: '#1e3a8a',
                        },
                        amber: {
                            400: '#fbbf24',
                            500: '#f59e0b',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .glass-header {
            background: rgba(15, 23, 42, 0.85);
            backdrop-filter: blur(16px);
        }
        .book-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .book-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 30px -10px rgba(37, 99, 235, 0.25);
        }
        .modal-blur {
            backdrop-filter: blur(8px);
        }
        @keyframes pulse-ring {
            0% { transform: scale(0.95); opacity: 0.8; }
            50% { transform: scale(1.05); opacity: 0.4; }
            100% { transform: scale(0.95); opacity: 0.8; }
        }
        .pulse-effect {
            animation: pulse-ring 3s infinite ease-in-out;
        }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 font-sans antialiased min-h-screen flex flex-col">

    <!-- Navigation Header -->
    <header class="sticky top-0 z-40 w-full glass-header border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <a href="/" class="flex items-center space-x-3 group">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-blue-600 to-indigo-500 flex items-center justify-center shadow-lg shadow-blue-500/30 group-hover:scale-105 transition-transform">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                </div>
                <div>
                    <span class="font-serif text-2xl font-bold tracking-tight text-white">Book<span class="text-blue-500">Verse</span></span>
                    <span class="block text-[10px] tracking-widest text-slate-400 uppercase font-semibold"></span>
                </div>
            </a>

            <div class="flex items-center space-x-4">
                <a href="{{ route('admin.login') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-slate-300 hover:text-white bg-slate-800/80 hover:bg-slate-800 border border-slate-700/80 rounded-xl transition">
                    <svg class="w-4 h-4 mr-2 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 002-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                    Admin Portal
                </a>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="relative overflow-hidden pt-12 pb-16 bg-gradient-to-b from-slate-950 via-slate-900 to-slate-950 border-b border-slate-800/60">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-blue-900/20 via-slate-950/0 to-slate-950/0 pointer-events-none"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-3xl mx-auto">
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-blue-500/10 text-blue-400 border border-blue-500/20 mb-6">
                    <span class="w-2 h-2 rounded-full bg-blue-400 animate-pulse"></span>
                    Instant PDF & ePub Digital Delivery
                </span>
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-serif font-bold text-white tracking-tight leading-tight">
                    Read The Best Books. <br class="hidden sm:inline" />
                    <span class="bg-clip-text text-transparent bg-gradient-to-r from-blue-400 via-indigo-300 to-purple-400">Pay Digitally in Seconds.</span>
                </h1>
                <p class="mt-5 text-lg text-slate-400 leading-relaxed">
                    Explore curated tech, business, and self-improvement bestsellers. Complete payment seamlessly via QRIS or E-Wallet and get instant access to your digital bookshelf.
                </p>

                <!-- Search Bar -->
                <div class="mt-8 max-w-xl mx-auto relative">
                    <div class="relative flex items-center">
                        <svg class="w-5 h-5 absolute left-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        <input id="searchInput" type="text" onkeyup="filterBooks()" placeholder="Search by title, author, or ISBN..." class="w-full pl-12 pr-4 py-3.5 bg-slate-900/90 border border-slate-700/80 rounded-2xl text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm transition shadow-inner">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Catalog -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 flex-1">
        <div class="flex items-center justify-between mb-8 pb-4 border-b border-slate-800">
            <div>
                <h2 class="text-2xl font-serif font-bold text-white">Featured Digital Catalog</h2>
                <p class="text-xs text-slate-400 mt-1">Instant license & download link upon checkout</p>
            </div>
            <span id="bookCount" class="text-xs font-semibold px-3 py-1 bg-slate-800 text-slate-300 rounded-lg border border-slate-700">Loading catalog...</span>
        </div>

        <!-- Book Grid -->
        <div id="booksGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @php
                $books = \App\Models\Product::where('is_active', true)->get();
            @endphp

            @foreach ($books as $book)
                <div class="book-card bg-slate-900/80 border border-slate-800 rounded-2xl overflow-hidden flex flex-col justify-between" data-title="{{ strtolower($book->title) }}" data-author="{{ strtolower($book->author ?? '') }}" data-isbn="{{ strtolower($book->isbn ?? '') }}">
                    <div>
                        <!-- Cover Image Container -->
                        <div class="relative h-64 overflow-hidden bg-slate-950 flex items-center justify-center p-4">
                            <img src="{{ $book->image_url }}" alt="{{ $book->title }}" class="h-full object-contain drop-shadow-2xl transition-transform duration-500 hover:scale-105 rounded">
                            <span class="absolute top-3 right-3 px-2.5 py-1 text-[11px] font-bold tracking-wide uppercase rounded-md bg-blue-600/90 text-white shadow-lg backdrop-blur">
                                {{ $book->format ?? 'eBook (PDF)' }}
                            </span>
                        </div>

                        <!-- Content -->
                        <div class="p-6">
                            <span class="text-xs font-semibold text-blue-400 uppercase tracking-wider block mb-1">
                                Author: {{ $book->author ?? 'Featured Author' }}
                            </span>
                            <h3 class="text-lg font-bold text-white line-clamp-2 hover:text-blue-300 transition">
                                {{ $book->title }}
                            </h3>
                            <p class="text-xs text-slate-400 mt-2 line-clamp-3 leading-relaxed">
                                {{ $book->description }}
                            </p>
                            @if($book->isbn)
                                <span class="inline-block mt-3 text-[11px] font-mono text-slate-500 bg-slate-950 px-2 py-0.5 rounded border border-slate-800">
                                    ISBN: {{ $book->isbn }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Footer / Purchase Action -->
                    <div class="px-6 pb-6 pt-2 border-t border-slate-800/80 flex items-center justify-between">
                        <div>
                            <span class="text-[10px] text-slate-400 uppercase block font-semibold">Instant Price</span>
                            <span class="text-2xl font-extrabold text-white">${{ number_format($book->price_amount, 2) }}</span>
                        </div>
                        <button onclick="openPaymentModal({{ $book->id }}, '{{ addslashes($book->title) }}', {{ $book->price_amount }}, '{{ $book->download_link ?? 'https://example.com/downloads/ebook.pdf' }}')" class="inline-flex items-center px-4 py-2.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white font-semibold text-xs rounded-xl shadow-lg shadow-blue-600/30 hover:shadow-blue-600/50 transition-all">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                            Buy & Download
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-800 bg-slate-950 py-8 text-center text-xs text-slate-500">
        <p>&copy; {{ date('Y') }} BookVerse Digital Payment System. Powered by Laravel 9 & PHP 8.0.</p>
    </footer>

    <!-- Digital Payment Modal -->
    <div id="paymentModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-slate-950/80 modal-blur">
        <div class="bg-slate-900 border border-slate-800 rounded-3xl max-w-md w-full p-6 shadow-2xl relative overflow-hidden">
            <button onclick="closePaymentModal()" class="absolute top-4 right-4 text-slate-400 hover:text-white transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>

            <!-- Step 1: Checkout Form -->
            <div id="modalStep1">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="w-10 h-10 rounded-xl bg-blue-600/20 border border-blue-500/30 flex items-center justify-center text-blue-400 font-bold">
                        1
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-white">Digital Checkout</h3>
                        <p class="text-xs text-slate-400">Scan QR Code or Select Gateway to complete order</p>
                    </div>
                </div>

                <div class="bg-slate-950 p-4 rounded-2xl border border-slate-800 mb-5">
                    <span class="text-[11px] text-slate-400 font-semibold uppercase block">Selected Book</span>
                    <h4 id="modalBookTitle" class="text-sm font-bold text-white line-clamp-1">Book Title</h4>
                    <div class="flex items-center justify-between mt-2 pt-2 border-t border-slate-800">
                        <span class="text-xs text-slate-400">Total Payable Amount:</span>
                        <span id="modalBookPrice" class="text-xl font-extrabold text-blue-400">$0.00</span>
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1.5">Your Email (For Digital Invoice & License)</label>
                        <input id="customerEmail" type="email" value="customer@example.com" class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1.5">Payment Method</label>
                        <div class="grid grid-cols-2 gap-2">
                            <label class="flex items-center justify-between p-3 bg-slate-950 border border-blue-500/40 rounded-xl cursor-pointer">
                                <div class="flex items-center space-x-2">
                                    <input type="radio" name="paymentMethod" value="qris" checked class="text-blue-600 focus:ring-0">
                                    <span class="text-xs font-semibold text-white">QRIS / Instant QR</span>
                                </div>
                                <span class="text-[10px] bg-blue-500/20 text-blue-400 px-1.5 py-0.5 rounded font-mono">⚡ 5s</span>
                            </label>
                            <label class="flex items-center justify-between p-3 bg-slate-950 border border-slate-800 rounded-xl cursor-pointer">
                                <div class="flex items-center space-x-2">
                                    <input type="radio" name="paymentMethod" value="ewallet" class="text-blue-600 focus:ring-0">
                                    <span class="text-xs font-semibold text-white">E-Wallet / Card</span>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                <button onclick="processDigitalPayment()" class="mt-6 w-full py-3.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white font-bold text-sm rounded-xl shadow-lg shadow-blue-600/30 transition-all flex items-center justify-center">
                    <span>Generate Instant QR Code</span>
                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                    </svg>
                </button>
            </div>

            <!-- Step 2: Simulated QR Payment & Instant Download -->
            <div id="modalStep2" class="hidden text-center py-4">
                <div class="w-12 h-12 rounded-full bg-emerald-500/10 text-emerald-400 flex items-center justify-center mx-auto mb-3 border border-emerald-500/20">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-white">Scan & Pay</h3>
                <p class="text-xs text-slate-400 mt-0.5">Use any Mobile Banking or E-Wallet App</p>

                <!-- Simulated QR Code -->
                <div class="my-5 p-4 bg-white rounded-2xl inline-block shadow-xl border-4 border-blue-500">
                    <img id="qrCodeImg" src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=BOOKVERSE_PAYMENT_QR" alt="QR Code" class="w-44 h-44 mx-auto">
                    <span class="block text-[11px] text-slate-800 font-bold mt-2 font-mono" id="simulatedTrxRef">TRX-BOOK-9912</span>
                </div>

                <div class="bg-slate-950 p-3 rounded-xl border border-slate-800 text-left text-xs mb-4 space-y-1">
                    <div class="flex justify-between"><span class="text-slate-400">Status:</span><span class="text-amber-400 font-bold animate-pulse" id="paymentStatusText">Awaiting Payment...</span></div>
                    <div class="flex justify-between"><span class="text-slate-400">Order ID:</span><span class="text-slate-200 font-mono" id="simulatedOrderId">ORD-2026-008</span></div>
                </div>

                <button onclick="simulatePaymentSuccess()" class="w-full py-3 bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs rounded-xl shadow-lg shadow-emerald-600/30 transition-all flex items-center justify-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    Simulate Successful Digital Payment
                </button>
            </div>

            <!-- Step 3: Payment Completed & Instant eBook Access -->
            <div id="modalStep3" class="hidden text-center py-4">
                <div class="w-16 h-16 rounded-full bg-blue-500/20 text-blue-400 flex items-center justify-center mx-auto mb-4 border border-blue-500/40">
                    <svg class="w-8 h-8 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-extrabold text-white">Payment Confirmed!</h3>
                <p class="text-xs text-slate-300 mt-1">Thank you for your purchase. Your digital license is active.</p>

                <div class="bg-blue-950/40 border border-blue-500/30 p-4 rounded-2xl my-5 text-left">
                    <span class="text-[10px] text-blue-400 font-bold uppercase tracking-wider block">Digital Download Ready</span>
                    <h4 id="successBookTitle" class="text-sm font-bold text-white mt-1">Book Title</h4>
                    <a id="downloadBtn" href="#" target="_blank" class="mt-3 w-full py-2.5 bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs rounded-xl inline-flex items-center justify-center shadow-lg transition">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                        </svg>
                        Download eBook (PDF)
                    </a>
                </div>

                <button onclick="closePaymentModal()" class="w-full py-2.5 bg-slate-800 hover:bg-slate-700 text-slate-300 font-semibold text-xs rounded-xl transition">
                    Done & Return to Bookstore
                </button>
            </div>
        </div>
    </div>

    <!-- Client-side Logic -->
    <script>
        let currentBook = {};

        function updateBookCount() {
            const visibleBooks = document.querySelectorAll('#booksGrid > div:not(.hidden)').length;
            document.getElementById('bookCount').innerText = `${visibleBooks} Books Available`;
        }

        function filterBooks() {
            const query = document.getElementById('searchInput').value.toLowerCase();
            const cards = document.querySelectorAll('#booksGrid > div');
            
            cards.forEach(card => {
                const title = card.getAttribute('data-title');
                const author = card.getAttribute('data-author');
                const isbn = card.getAttribute('data-isbn');

                if (title.includes(query) || author.includes(query) || isbn.includes(query)) {
                    card.classList.remove('hidden');
                } else {
                    card.classList.add('hidden');
                }
            });
            updateBookCount();
        }

        function openPaymentModal(id, title, price, downloadLink) {
            currentBook = { id, title, price, downloadLink };
            document.getElementById('modalBookTitle').innerText = title;
            document.getElementById('modalBookPrice').innerText = '$' + parseFloat(price).toFixed(2);
            document.getElementById('modalStep1').classList.remove('hidden');
            document.getElementById('modalStep2').classList.add('hidden');
            document.getElementById('modalStep3').classList.add('hidden');
            document.getElementById('paymentModal').classList.remove('hidden');
        }

        function closePaymentModal() {
            document.getElementById('paymentModal').classList.add('hidden');
        }

        function processDigitalPayment() {
            const email = document.getElementById('customerEmail').value;
            if (!email) {
                alert('Please enter your email address for digital delivery.');
                return;
            }

            const randRef = 'TRX-BOOK-' + Math.floor(100000 + Math.random() * 900000);
            const randOrd = 'ORD-' + Math.floor(1000 + Math.random() * 9000);

            document.getElementById('simulatedTrxRef').innerText = randRef;
            document.getElementById('simulatedOrderId').innerText = randOrd;

            // Generate real QR code image URL
            const qrData = encodeURIComponent(`BOOKVERSE:${randOrd}:${currentBook.price}:${email}`);
            document.getElementById('qrCodeImg').src = `https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=${qrData}`;

            document.getElementById('modalStep1').classList.add('hidden');
            document.getElementById('modalStep2').classList.remove('hidden');
        }

        function simulatePaymentSuccess() {
            document.getElementById('paymentStatusText').innerText = 'PAID - VERIFIED';
            document.getElementById('paymentStatusText').className = 'text-emerald-400 font-bold';

            setTimeout(() => {
                document.getElementById('successBookTitle').innerText = currentBook.title;
                document.getElementById('downloadBtn').href = currentBook.downloadLink || '#';
                document.getElementById('modalStep2').classList.add('hidden');
                document.getElementById('modalStep3').classList.remove('hidden');
            }, 600);
        }

        document.addEventListener('DOMContentLoaded', updateBookCount);
    </script>
</body>
</html>
