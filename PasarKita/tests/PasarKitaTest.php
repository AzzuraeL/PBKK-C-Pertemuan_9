<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use Tests\Support\Fixture;

final class PasarKitaTest extends TestCase
{
    private Fixture $fixture;

    protected function setUp(): void
    {
        if (! extension_loaded('sqlite3') || ! extension_loaded('curl') || ! extension_loaded('gd') || ! function_exists('proc_open')) {
            self::markTestSkipped('SQLite3, cURL, GD, and proc_open are required.');
        }
        $this->fixture = new Fixture();
    }

    protected function tearDown(): void
    {
        if (isset($this->fixture)) {
            $this->fixture->close();
        }
    }

    public function testPublicStorefrontSearchCategoryAndImage(): void
    {
        $guest = $this->client();
        $home = $this->request($guest, '/');
        self::assertSame(200, $home['status']);
        self::assertStringContainsString('Perlengkapan Kerja', $home['body']);

        $catalog = $this->request($guest, '/products?category=aksesori-meja');
        self::assertSame(200, $catalog['status']);
        self::assertStringContainsString('Matras Meja Kulit Sintetis', $catalog['body']);
        self::assertStringNotContainsString('Tumbler Baja Tahan Karat', $catalog['body']);

        $detail = $this->request($guest, '/products/matras-meja-kulit');
        self::assertSame(200, $detail['status']);
        self::assertStringContainsString('145.000', $detail['body']);

        $img = $this->request($guest, '/products/matras-meja-kulit/image');
        self::assertSame(200, $img['status']);
        self::assertSame('nosniff', $img['headers']['x-content-type-options']);
        self::assertSame(404, $this->request($guest, '/products/tidak-ada')['status']);
    }

    public function testRegisterLoginRoleIsolationAndLogout(): void
    {
        $guest = $this->client();
        $regForm = $this->request($guest, '/register');
        self::assertSame(200, $regForm['status']);
        $reg = $this->submit($guest, '/register', $regForm, [
            'name'                  => 'Sari Pelanggan',
            'email'                 => 'sari@pasarkita.test',
            'password'              => 'SariPassword123!',
            'password_confirmation' => 'SariPassword123!',
        ]);
        self::assertSame(303, $reg['status']);
        self::assertSame(403, $this->request($guest, '/admin/dashboard')['status']);

        $dash = $this->request($guest, '/customer/dashboard');
        self::assertSame(200, $dash['status']);
        $out = $this->submit($guest, '/logout', $dash);
        self::assertSame(303, $out['status']);
        self::assertSame(302, $this->request($guest, '/customer/dashboard')['status']);
    }

    public function testShoppingCheckoutBankTransferVerificationAndAnalytics(): void
    {
        $customer = $this->login('customer');
        $prod = $this->request($customer, '/products/matras-meja-kulit');
        self::assertSame(303, $this->submit($customer, '/cart/items', $prod, ['product_id' => '1', 'quantity' => '2'])['status']);

        $cart = $this->request($customer, '/cart');
        self::assertStringContainsString('Matras Meja Kulit Sintetis', $cart['body']);
        self::assertStringContainsString('290.000', $cart['body']);

        $checkoutPage = $this->request($customer, '/checkout');
        preg_match('/name="checkout_token" value="([^"]+)"/', $checkoutPage['body'], $tok);
        preg_match('/name="cart_revision" value="([^"]+)"/', $checkoutPage['body'], $rev);
        $ordered = $this->submit($customer, '/checkout', $checkoutPage, [
            'checkout_token'   => $tok[1],
            'cart_revision'    => $rev[1],
            'shipping_name'    => 'Pelanggan Demo',
            'shipping_phone'   => '08123456789',
            'shipping_address' => 'Jl. Mawar No. 10, Surabaya',
        ]);
        self::assertSame(303, $ordered['status']);
        $orderRow = $this->fixture->database->table('orders')->orderBy('id', 'DESC')->get()->getRowArray();
        $orderNum = $orderRow['order_number'];

        // Verify stock deducted from 18 to 16
        $productAfter = $this->fixture->database->table('products')->where('id', 1)->get()->getRowArray();
        self::assertSame(16, (int) $productAfter['stock']);

        // Customer submits bank_transfer payment
        $orderPage = $this->request($customer, '/orders/' . $orderNum);
        self::assertSame(303, $this->submit($customer, '/orders/' . $orderNum . '/payment', $orderPage, [
            'method'              => 'bank_transfer',
            'previous_payment_id' => '0',
        ])['status']);

        // Admin approves, ships, completes
        $admin = $this->login('admin');
        $adminOrder = $this->request($admin, '/admin/orders/' . $orderNum);
        $paymentRow = $this->fixture->database->table('payments')->where('order_id', $orderRow['id'])->get()->getRowArray();
        self::assertSame(303, $this->submit($admin, '/admin/orders/' . $orderNum . '/payment/approve', $adminOrder, ['payment_id' => $paymentRow['id']])['status']);
        $adminOrder = $this->request($admin, '/admin/orders/' . $orderNum);
        self::assertSame(303, $this->submit($admin, '/admin/orders/' . $orderNum . '/ship', $adminOrder)['status']);
        $adminOrder = $this->request($admin, '/admin/orders/' . $orderNum);
        self::assertSame(303, $this->submit($admin, '/admin/orders/' . $orderNum . '/complete', $adminOrder)['status']);

        $analytics = $this->request($admin, '/admin/analytics?range=30');
        self::assertSame(200, $analytics['status']);
        self::assertStringContainsString('290.000', $analytics['body']);
    }

    public function testCancelOrderRestoresStockAndAdminInventoryAndProductUpload(): void
    {
        $customer = $this->login('customer');
        $prod = $this->request($customer, '/products/lampu-meja-led-lipat');
        self::assertSame(303, $this->submit($customer, '/cart/items', $prod, ['product_id' => '3', 'quantity' => '3'])['status']);
        $checkoutPage = $this->request($customer, '/checkout');
        preg_match('/name="checkout_token" value="([^"]+)"/', $checkoutPage['body'], $tok);
        preg_match('/name="cart_revision" value="([^"]+)"/', $checkoutPage['body'], $rev);
        $this->submit($customer, '/checkout', $checkoutPage, [
            'checkout_token'   => $tok[1],
            'cart_revision'    => $rev[1],
            'shipping_name'    => 'Pelanggan Demo',
            'shipping_phone'   => '08123456789',
            'shipping_address' => 'Surabaya',
        ]);
        $orderRow = $this->fixture->database->table('orders')->orderBy('id', 'DESC')->get()->getRowArray();
        self::assertSame(12, (int) $this->fixture->database->table('products')->where('id', 3)->get()->getRowArray()['stock']);

        $orderPage = $this->request($customer, '/orders/' . $orderRow['order_number']);
        self::assertSame(303, $this->submit($customer, '/orders/' . $orderRow['order_number'] . '/cancel', $orderPage)['status']);
        self::assertSame(15, (int) $this->fixture->database->table('products')->where('id', 3)->get()->getRowArray()['stock']);

        $admin = $this->login('admin');
        $adjPage = $this->request($admin, '/admin/inventory/3/adjust');
        self::assertSame(303, $this->submit($admin, '/admin/inventory/3/adjust', $adjPage, ['delta' => '5', 'note' => 'Restok gudang'])['status']);
        self::assertSame(20, (int) $this->fixture->database->table('products')->where('id', 3)->get()->getRowArray()['stock']);

        // Admin product create with PNG upload
        $img = imagecreatetruecolor(240, 180);
        imagefill($img, 0, 0, imagecolorallocate($img, 185, 28, 28));
        ob_start();
        imagepng($img);
        $png = ob_get_clean();

        $createPage = $this->request($admin, '/admin/products/create');
        $res = $this->submit($admin, '/admin/products', $createPage, [
            'category_id' => '1',
            'name'        => 'Sandaran Kaki Ergonomis',
            'slug'        => 'sandaran-kaki-ergonomis',
            'price'       => '175000',
            'stock'       => '10',
            'is_active'   => '1',
            'description' => 'Sandaran kaki anti selip untuk meja kerja.',
            'image'       => new CURLStringFile($png, 'produk.png', 'image/png'),
        ]);
        self::assertSame(303, $res['status']);
        $served = $this->request($admin, '/products/sandaran-kaki-ergonomis/image');
        self::assertSame(200, $served['status']);
        self::assertSame('image/png', $served['headers']['content-type']);
    }

    private function login(string $role): CurlHandle
    {
        $client = $this->client();
        $form = $this->request($client, '/login');
        $res = $this->submit($client, '/login', $form, $this->fixture->accounts[$role]);
        self::assertSame(303, $res['status']);

        return $client;
    }

    private function client(): CurlHandle
    {
        $client = curl_init();
        curl_setopt_array($client, [CURLOPT_NOPROXY => '127.0.0.1', CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 5, CURLOPT_COOKIEFILE => '']);

        return $client;
    }

    private function submit(CurlHandle $client, string $path, array $form, array $data = []): array
    {
        self::assertSame(1, preg_match('/name="pasarkita_csrf" value="([^"]+)"/', $form['body'], $token));

        return $this->request($client, $path, $data + ['pasarkita_csrf' => $token[1]]);
    }

    private function request(CurlHandle $client, string $path, ?array $data = null): array
    {
        $headers = [];
        $payload = array_filter($data ?? [], static fn ($v) => $v instanceof CURLStringFile) ? $data : http_build_query($data ?? []);
        curl_setopt_array($client, [
            CURLOPT_URL            => $this->fixture->url . ltrim($path, '/'),
            CURLOPT_HEADERFUNCTION => static function (CurlHandle $ch, string $line) use (&$headers): int {
                if (str_contains($line, ':')) {
                    [$name, $value] = explode(':', $line, 2);
                    $headers[strtolower($name)] = trim($value);
                }

                return strlen($line);
            },
        ] + ($data === null ? [CURLOPT_HTTPGET => true] : [CURLOPT_POST => true, CURLOPT_POSTFIELDS => $payload]));
        $body = curl_exec($client);
        self::assertIsString($body, curl_error($client));

        return ['status' => curl_getinfo($client, CURLINFO_RESPONSE_CODE), 'body' => $body, 'headers' => $headers];
    }
}
