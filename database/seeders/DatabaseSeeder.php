<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Settings
        Setting::set('store_name', 'BookVerse FinTech Store');
        Setting::set('store_email', 'admin@bookverse.com');
        Setting::set('currency', 'USD');
        Setting::set('low_stock_threshold', '10');
        Setting::set('enable_aba_khqr', '1');
        Setting::set('enable_credit_card', '1');
        Setting::set('enable_cod', '1');

        // 2. Seed Admin Users
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'uuid' => (string) Str::uuid(),
                'name' => 'Super Admin',
                'password' => bcrypt('password'),
                'role' => 'super_admin',
                'is_active' => true,
                'phone_number' => '+855 12 345 678',
            ]
        );

        // 3. Seed Customers
        $customerData = [
            ['name' => 'Sophal Chan', 'email' => 'sophal.chan@example.com', 'phone' => '+855 12 888 999'],
            ['name' => 'Bopha Lim', 'email' => 'bopha.lim@example.com', 'phone' => '+855 92 111 222'],
            ['name' => 'Rotha Chea', 'email' => 'rotha.chea@example.com', 'phone' => '+855 77 333 444'],
            ['name' => 'David Miller', 'email' => 'david.m@example.com', 'phone' => '+1 415 555 0199'],
            ['name' => 'Sarah Jenkins', 'email' => 'sarah.j@example.com', 'phone' => '+1 212 555 0148'],
            ['name' => 'Kimheng Vang', 'email' => 'kimheng@example.com', 'phone' => '+855 98 777 666'],
            ['name' => 'Piseth Morn', 'email' => 'piseth.morn@example.com', 'phone' => '+855 16 555 444'],
            ['name' => 'Elena Rostova', 'email' => 'elena.rostova@example.com', 'phone' => '+44 20 7946 0912'],
        ];

        $customers = [];
        foreach ($customerData as $c) {
            $customers[] = User::updateOrCreate(
                ['email' => $c['email']],
                [
                    'uuid' => (string) Str::uuid(),
                    'name' => $c['name'],
                    'password' => bcrypt('password'),
                    'role' => 'customer',
                    'is_active' => true,
                    'phone_number' => $c['phone'],
                ]
            );
        }

        // 4. Seed Categories
        $categoriesData = [
            [
                'name' => 'Software & Engineering',
                'slug' => 'software-engineering',
                'description' => 'System architecture, clean code, DevOps, and cloud computing.',
                'icon' => 'code',
            ],
            [
                'name' => 'FinTech & Digital Payments',
                'slug' => 'fintech-digital-payments',
                'description' => 'Blockchain, open banking, payment gateways, and banking security.',
                'icon' => 'credit-card',
            ],
            [
                'name' => 'Data Science & AI',
                'slug' => 'data-science-ai',
                'description' => 'Machine learning, neural networks, algorithms, and big data.',
                'icon' => 'cpu',
            ],
            [
                'name' => 'Business & Finance',
                'slug' => 'business-finance',
                'description' => 'Financial markets, investment strategies, and corporate management.',
                'icon' => 'trending-up',
            ],
            [
                'name' => 'Self-Improvement',
                'slug' => 'self-improvement',
                'description' => 'Habit building, personal finance, productivity, and leadership.',
                'icon' => 'zap',
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = Category::updateOrCreate(
                ['slug' => $cat['slug']],
                $cat
            );
        }

        // 5. Seed Books
        $booksData = [
            [
                'sku' => 'BOOK-CC-001',
                'title' => 'Clean Code: Handbook of Agile Software Craftsmanship',
                'slug' => 'clean-code',
                'author' => 'Robert C. Martin',
                'isbn' => '978-0132350884',
                'format' => 'Hardcover / eBook',
                'description' => 'Even bad code can function. But if code isn\'t clean, it can bring a development organization to its knees.',
                'image_url' => 'https://images.unsplash.com/photo-1532012197267-da84d127e765?w=500&auto=format&fit=crop&q=80',
                'price_amount' => 29.99,
                'currency' => 'USD',
                'stock_physical' => 45,
                'category_id' => $categories['software-engineering']->id,
            ],
            [
                'sku' => 'BOOK-DDIA-002',
                'title' => 'Designing Data-Intensive Applications',
                'slug' => 'designing-data-intensive-applications',
                'author' => 'Martin Kleppmann',
                'isbn' => '978-1449373320',
                'format' => 'Paperback',
                'description' => 'Data is at the center of many challenges in system design today. Explore scalability, reliability, and consistency.',
                'image_url' => 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?w=500&auto=format&fit=crop&q=80',
                'price_amount' => 34.50,
                'currency' => 'USD',
                'stock_physical' => 18,
                'category_id' => $categories['data-science-ai']->id,
            ],
            [
                'sku' => 'BOOK-FIN-003',
                'title' => 'FinTech Blueprint: Modern Payment Architecture',
                'slug' => 'fintech-blueprint',
                'author' => 'Alexander Vance',
                'isbn' => '978-0321125215',
                'format' => 'Hardcover',
                'description' => 'Comprehensive guide to building modern KHQR gateways, instant settlement engines, and bank API integration.',
                'image_url' => 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?w=500&auto=format&fit=crop&q=80',
                'price_amount' => 42.00,
                'currency' => 'USD',
                'stock_physical' => 6, // Low stock
                'category_id' => $categories['fintech-digital-payments']->id,
            ],
            [
                'sku' => 'BOOK-AH-004',
                'title' => 'Atomic Habits: An Easy Way to Build Good Habits',
                'slug' => 'atomic-habits',
                'author' => 'James Clear',
                'isbn' => '978-0735211292',
                'format' => 'Paperback',
                'description' => 'Tiny changes, remarkable results. Learn how 1% improvements stack into massive compound success.',
                'image_url' => 'https://images.unsplash.com/photo-1512820790803-83ca734da794?w=500&auto=format&fit=crop&q=80',
                'price_amount' => 19.99,
                'currency' => 'USD',
                'stock_physical' => 60,
                'category_id' => $categories['self-improvement']->id,
            ],
            [
                'sku' => 'BOOK-TP-005',
                'title' => 'The Pragmatic Programmer: 20th Anniversary Edition',
                'slug' => 'the-pragmatic-programmer',
                'author' => 'David Thomas & Andrew Hunt',
                'isbn' => '978-0135957059',
                'format' => 'eBook',
                'description' => 'Illustrates the best practices and major pitfalls of software development in modern agile environments.',
                'image_url' => 'https://images.unsplash.com/photo-1589829085413-56de8ae18c73?w=500&auto=format&fit=crop&q=80',
                'price_amount' => 31.99,
                'currency' => 'USD',
                'stock_physical' => 4, // Low stock
                'category_id' => $categories['software-engineering']->id,
            ],
            [
                'sku' => 'BOOK-POM-006',
                'title' => 'The Psychology of Money: Timeless Lessons on Wealth',
                'slug' => 'psychology-of-money',
                'author' => 'Morgan Housel',
                'isbn' => '978-0857197689',
                'format' => 'Hardcover',
                'description' => 'Doing well with money isn\'t about what you know. It\'s about how you behave in unpredictable market conditions.',
                'image_url' => 'https://images.unsplash.com/photo-1554774853-aae0a22c8aa4?w=500&auto=format&fit=crop&q=80',
                'price_amount' => 16.50,
                'currency' => 'USD',
                'stock_physical' => 25,
                'category_id' => $categories['business-finance']->id,
            ],
            [
                'sku' => 'BOOK-AI-007',
                'title' => 'Deep Learning & Neural Networks in Financial Tech',
                'slug' => 'deep-learning-financial-tech',
                'author' => 'Dr. Elena Rostova',
                'isbn' => '978-0262035613',
                'format' => 'Hardcover',
                'description' => 'Applying AI for fraud detection in real-time KHQR payment settlements and algorithmic credit scoring.',
                'image_url' => 'https://images.unsplash.com/photo-1509228468518-180dd4864904?w=500&auto=format&fit=crop&q=80',
                'price_amount' => 49.99,
                'currency' => 'USD',
                'stock_physical' => 0, // Out of stock
                'category_id' => $categories['data-science-ai']->id,
            ],
            [
                'sku' => 'BOOK-KH-008',
                'title' => 'Digital Banking in SEA & KHQR Revolution',
                'slug' => 'digital-banking-sea-khqr',
                'author' => 'Vannak Heng',
                'isbn' => '978-9995001234',
                'format' => 'Paperback',
                'description' => 'Insights into how Bakong and KHQR standard changed retail digital payments across Cambodia and ASEAN.',
                'image_url' => 'https://images.unsplash.com/photo-1559526324-4b87b5e36e44?w=500&auto=format&fit=crop&q=80',
                'price_amount' => 24.00,
                'currency' => 'USD',
                'stock_physical' => 30,
                'category_id' => $categories['fintech-digital-payments']->id,
            ],
            [
                'sku' => 'BOOK-SA-009',
                'title' => 'Sapiens: A Brief History of Humankind',
                'slug' => 'sapiens-brief-history',
                'author' => 'Yuval Noah Harari',
                'isbn' => '978-0062316097',
                'format' => 'Paperback',
                'description' => '100,000 years ago, at least six human species inhabited the earth. Today there is just one: Homo sapiens.',
                'image_url' => 'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?w=500&auto=format&fit=crop&q=80',
                'price_amount' => 22.00,
                'currency' => 'USD',
                'stock_physical' => 5, // Low stock
                'category_id' => $categories['self-improvement']->id,
            ],
        ];

        $products = [];
        foreach ($booksData as $b) {
            $products[] = Product::updateOrCreate(
                ['sku' => $b['sku']],
                array_merge($b, ['is_active' => true, 'stock_reserved' => 0, 'version' => 1])
            );
        }

        // 6. Seed Orders and Payments (spanning across last 30 days including TODAY)
        $paymentMethods = ['aba_khqr', 'aba_khqr', 'credit_card', 'cash_on_delivery'];
        $orderStatuses = ['completed', 'completed', 'completed', 'processing', 'shipped', 'confirmed', 'pending', 'cancelled'];

        $orderIndex = 1001;

        for ($i = 0; $i < 28; $i++) {
            // Distribute dates: 4 orders today, 4 yesterday, rest spread across 30 days
            if ($i < 4) {
                $orderDate = Carbon::now()->subHours(rand(1, 10));
            } elseif ($i < 8) {
                $orderDate = Carbon::yesterday()->subHours(rand(1, 12));
            } else {
                $orderDate = Carbon::now()->subDays(rand(2, 28))->subHours(rand(1, 15));
            }

            $customer = $customers[array_rand($customers)];
            $status = $orderStatuses[array_rand($orderStatuses)];

            // Pick 1 to 3 products
            $numItems = rand(1, 3);
            $selectedKeys = (array) array_rand($products, $numItems);

            $subtotal = 0;
            $itemsData = [];

            foreach ($selectedKeys as $pIdx) {
                $prod = $products[$pIdx];
                $qty = rand(1, 2);
                $unitPrice = (float) $prod->price_amount;
                $lineTotal = $unitPrice * $qty;
                $subtotal += $lineTotal;

                $itemsData[] = [
                    'product_id' => $prod->id,
                    'sku' => $prod->sku,
                    'title' => $prod->title,
                    'unit_price' => $unitPrice,
                    'quantity' => $qty,
                    'total_price' => $lineTotal,
                ];
            }

            $tax = round($subtotal * 0.05, 2);
            $total = $subtotal + $tax;

            $order = Order::create([
                'order_uuid' => (string) Str::uuid(),
                'order_number' => 'ORD-' . $orderDate->format('Ymd') . '-' . ($orderIndex++),
                'user_id' => $customer->id,
                'currency' => 'USD',
                'subtotal_amount' => $subtotal,
                'tax_amount' => $tax,
                'discount_amount' => 0,
                'total_amount' => $total,
                'status' => $status,
                'shipping_address_json' => [
                    'address_line' => rand(10, 99) . ' Monivong Blvd, Suite ' . rand(100, 500),
                    'city' => 'Phnom Penh',
                    'country' => 'Cambodia',
                    'postal_code' => '12000',
                ],
                'created_at' => $orderDate,
                'updated_at' => $orderDate,
            ]);

            foreach ($itemsData as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'product_sku_snapshot' => $item['sku'],
                    'product_name_snapshot' => $item['title'],
                    'unit_price' => $item['unit_price'],
                    'quantity' => $item['quantity'],
                    'total_price' => $item['total_price'],
                    'created_at' => $orderDate,
                ]);
            }

            // Create Payment for this order
            $method = $paymentMethods[array_rand($paymentMethods)];

            // Payment status logic alignment
            if (in_array($status, ['completed', 'shipped', 'processing'])) {
                $pStatus = 'successful';
            } elseif ($status === 'cancelled') {
                $pStatus = 'failed';
            } else {
                $pStatus = (rand(1, 10) <= 7) ? 'successful' : (($method === 'cash_on_delivery') ? 'pending' : 'failed');
            }

            $gateway = match ($method) {
                'aba_khqr' => 'ABA Bank KHQR Gateway',
                'credit_card' => 'Visa/Mastercard Gateway',
                'cash_on_delivery' => 'COD Gateway',
                default => 'Digital Gateway',
            };

            Payment::create([
                'payment_uuid' => (string) Str::uuid(),
                'order_id' => $order->id,
                'gateway_name' => $gateway,
                'transaction_reference' => 'TRX-' . strtoupper(Str::random(10)),
                'external_reference' => 'EXT-' . rand(1000000, 9999999),
                'payment_method' => $method,
                'currency' => 'USD',
                'amount' => $total,
                'status' => $pStatus,
                'payment_date' => ($pStatus === 'successful') ? $orderDate : null,
                'created_at' => $orderDate,
                'updated_at' => $orderDate,
            ]);
        }
    }
}
