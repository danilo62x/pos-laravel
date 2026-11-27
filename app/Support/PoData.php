<?php

namespace App\Support;

/**
 * Canonical mock data for the POS / PDV template — mirrors pos/react
 * src/data/{mock,query,types}.ts and src/lib/format.ts.
 *
 * Raw values (names, SKUs, prices, stock) live here; human labels render via
 * the JS i18n bundle (payment methods, statuses, category names…). The resolved
 * arrays are serialized into the page (window.PO) so the Alpine stores
 * (po-pos / po-cash) read the same source as the React zustand stores.
 *
 * The sales builder reproduces the JS seeded PRNG byte-for-byte so the mock
 * is identical to pos/react.
 */
class PoData
{
    /** Curated Unsplash set — varejo/retail (mercearia, produtos de loja, prateleiras). IDs verificados. */
    private const IMG_RETAIL = [
        '1567958451986-2de427a4a0be', '1556742049-0cfed4f6a45d', '1556742044-3c52d6e88c62',
        '1489987707025-afc232f7ea0f', '1557804506-669a67965ba0', '1556742393-d75f468bfcb0',
        '1580913428735-bd3c269d6a82', '1542838132-92c53300491e', '1519085360753-af0119f7cbe7',
        '1607082348824-0a96f2a4b9da', '1518458028785-8fbcd101ebb9', '1521207418485-99c705420785',
    ];

    private static function imgHash(string $s): int
    {
        $h = 0;
        for ($k = 0; $k < strlen($s); $k++) {
            $h = ($h * 31 + ord($s[$k])) & 0xFFFFFFFF;
        }
        return $h;
    }

    private static function unsplash(string $id, int $w, int $h): string
    {
        return "https://images.unsplash.com/photo-{$id}?w={$w}&h={$h}&fit=crop&q=70&auto=format";
    }

    private static function pic(string $seed): string
    {
        $ids = self::IMG_RETAIL;
        return self::unsplash($ids[self::imgHash("pos-{$seed}") % count($ids)], 200, 200);
    }

    /** @return list<array<string,mixed>> */
    public static function categories(): array
    {
        return [
            ['id' => 1, 'key' => 'beverages', 'name' => 'Bebidas', 'color' => '#465fff'],
            ['id' => 2, 'key' => 'grocery', 'name' => 'Mercearia', 'color' => '#12b76a'],
            ['id' => 3, 'key' => 'bakery', 'name' => 'Padaria', 'color' => '#f79009'],
            ['id' => 4, 'key' => 'cleaning', 'name' => 'Limpeza', 'color' => '#0ba5ec'],
            ['id' => 5, 'key' => 'snacks', 'name' => 'Snacks', 'color' => '#f04438'],
            ['id' => 6, 'key' => 'dairy', 'name' => 'Laticínios', 'color' => '#7592ff'],
            ['id' => 7, 'key' => 'hygiene', 'name' => 'Higiene', 'color' => '#9333ea'],
            ['id' => 8, 'key' => 'frozen', 'name' => 'Congelados', 'color' => '#06b6d4'],
        ];
    }

    /** @return list<array<string,mixed>> */
    public static function suppliers(): array
    {
        return [
            ['id' => 1, 'name' => 'Distribuidora Aurora', 'contact' => 'Marcos Lima', 'email' => 'compras@aurora.com.br', 'phone' => '(11) 4002-8922', 'products' => 12, 'city' => 'São Paulo'],
            ['id' => 2, 'name' => 'Bebidas União', 'contact' => 'Patrícia Souza', 'email' => 'vendas@uniao.com', 'phone' => '(11) 3344-1100', 'products' => 8, 'city' => 'Guarulhos'],
            ['id' => 3, 'name' => 'Frigorífico Bom Boi', 'contact' => 'Carlos Mendes', 'email' => 'pedidos@bomboi.com.br', 'phone' => '(19) 3211-7788', 'products' => 6, 'city' => 'Campinas'],
            ['id' => 4, 'name' => 'Higiene & Cia', 'contact' => 'Renata Alves', 'email' => 'contato@higienecia.com', 'phone' => '(21) 2555-0099', 'products' => 9, 'city' => 'Rio de Janeiro'],
            ['id' => 5, 'name' => 'Padaria Central Atacado', 'contact' => 'João Pereira', 'email' => 'atacado@central.com.br', 'phone' => '(11) 2233-4455', 'products' => 5, 'city' => 'Osasco'],
            ['id' => 6, 'name' => 'Laticínios Vale Verde', 'contact' => 'Fernanda Dias', 'email' => 'comercial@valeverde.com', 'phone' => '(35) 3622-1010', 'products' => 7, 'city' => 'Pouso Alegre'],
            ['id' => 7, 'name' => 'Limpa Tudo Distribuição', 'contact' => 'Roberto Nunes', 'email' => 'sac@limpatudo.com', 'phone' => '(11) 4111-2233', 'products' => 10, 'city' => 'Barueri'],
            ['id' => 8, 'name' => 'Frozen Express', 'contact' => 'Aline Costa', 'email' => 'vendas@frozenexp.com', 'phone' => '(47) 3033-8080', 'products' => 6, 'city' => 'Joinville'],
        ];
    }

    /** Product seeds — [name, cat, price, cost, stock, min, unit]. @return list<array<string,mixed>> */
    private static function seeds(): array
    {
        return [
            // beverages
            ['Refrigerante Cola 2L', 1, 9.9, 6.2, 84, 24, 'un'],
            ['Água Mineral 500ml', 1, 2.5, 1.1, 240, 60, 'un'],
            ['Suco de Laranja 1L', 1, 8.49, 5.0, 12, 18, 'un'],
            ['Cerveja Pilsen Lata 350ml', 1, 4.29, 2.6, 320, 96, 'un'],
            ['Energético 250ml', 1, 7.99, 4.4, 56, 24, 'un'],
            ['Café Torrado 500g', 1, 16.9, 11.0, 38, 12, 'un'],
            // grocery
            ['Arroz Branco 5kg', 2, 27.9, 19.5, 64, 20, 'un'],
            ['Feijão Carioca 1kg', 2, 8.99, 5.5, 90, 30, 'un'],
            ['Açúcar Refinado 1kg', 2, 4.79, 2.9, 110, 40, 'un'],
            ['Óleo de Soja 900ml', 2, 7.49, 4.8, 8, 24, 'un'],
            ['Macarrão Espaguete 500g', 2, 4.29, 2.3, 130, 36, 'un'],
            ['Molho de Tomate 340g', 2, 3.19, 1.7, 96, 24, 'un'],
            ['Sal Refinado 1kg', 2, 2.49, 1.0, 75, 20, 'un'],
            // bakery
            ['Pão Francês', 3, 14.9, 7.0, 20, 5, 'kg'],
            ['Pão de Forma 500g', 3, 8.49, 4.5, 28, 12, 'un'],
            ['Bolo de Fubá 400g', 3, 12.9, 6.0, 6, 8, 'un'],
            ['Rosca Doce', 3, 9.9, 4.2, 14, 6, 'un'],
            // cleaning
            ['Detergente Neutro 500ml', 4, 2.99, 1.4, 150, 48, 'un'],
            ['Água Sanitária 2L', 4, 6.49, 3.5, 70, 24, 'un'],
            ['Sabão em Pó 1kg', 4, 12.9, 8.0, 44, 18, 'un'],
            ['Desinfetante 1L', 4, 5.49, 2.9, 9, 20, 'un'],
            ['Esponja Multiuso (pct 3)', 4, 4.19, 2.0, 88, 24, 'pct'],
            // snacks
            ['Batata Chips 100g', 5, 7.49, 4.0, 120, 36, 'un'],
            ['Biscoito Recheado 130g', 5, 3.29, 1.6, 200, 60, 'un'],
            ['Amendoim Salgado 200g', 5, 6.9, 3.4, 54, 18, 'un'],
            ['Chocolate ao Leite 90g', 5, 5.99, 3.1, 7, 24, 'un'],
            ['Salgadinho de Milho 150g', 5, 6.49, 3.3, 95, 30, 'un'],
            // dairy
            ['Leite Integral 1L', 6, 5.29, 3.4, 160, 48, 'un'],
            ['Queijo Mussarela 500g', 6, 24.9, 17.0, 22, 10, 'un'],
            ['Iogurte Natural 170g', 6, 3.49, 1.8, 11, 24, 'un'],
            ['Manteiga 200g', 6, 11.9, 7.5, 40, 12, 'un'],
            ['Requeijão 200g', 6, 8.99, 5.2, 33, 12, 'un'],
            // hygiene
            ['Papel Higiênico (12 rolos)', 7, 18.9, 11.5, 60, 18, 'pct'],
            ['Sabonete 90g', 7, 2.79, 1.2, 140, 48, 'un'],
            ['Shampoo 350ml', 7, 14.9, 9.0, 35, 12, 'un'],
            ['Creme Dental 90g', 7, 4.99, 2.4, 5, 24, 'un'],
            ['Desodorante Aerosol 150ml', 7, 13.9, 8.2, 28, 12, 'un'],
            // frozen
            ['Pizza Congelada Mussarela', 8, 19.9, 12.0, 26, 10, 'un'],
            ['Hambúrguer Bovino (cx 4)', 8, 16.9, 10.5, 4, 12, 'cx'],
            ['Batata Pré-frita 1kg', 8, 13.49, 8.0, 48, 18, 'un'],
            ['Sorvete Pote 2L', 8, 22.9, 14.0, 18, 8, 'un'],
        ];
    }

    /** @return list<array<string,mixed>> */
    public static function products(): array
    {
        $out = [];
        foreach (self::seeds() as $i => $s) {
            $id = $i + 1;
            $out[] = [
                'id' => $id,
                'name' => $s[0],
                'sku' => 'SKU-'.str_pad((string) $id, 4, '0', STR_PAD_LEFT),
                'barcode' => '789'.str_pad((string) (100000000 + $id * 137), 10, '0', STR_PAD_LEFT),
                'categoryId' => $s[1],
                'price' => $s[2],
                'cost' => $s[3],
                'stock' => $s[4],
                'minStock' => $s[5],
                'unit' => $s[6],
                'image' => self::pic((string) $id),
                'active' => true,
            ];
        }
        return $out;
    }

    private const OPERATORS = ['Ana Souza', 'Bruno Lima', 'Carla Dias'];
    private const PAYMENTS = ['cash', 'card', 'pix'];

    private static function round2(float $n): float
    {
        return round($n * 100) / 100;
    }

    /**
     * Deterministic, ~32 sales over the last 14 days. Reproduces the JS LCG
     * (makeRng/buildSales in mock.ts) so the data matches pos/react exactly.
     *
     * @return list<array<string,mixed>>
     */
    public static function sales(): array
    {
        // Seeded LCG: s = (s * 1103515245 + 12345) & 0x7fffffff; rng() = s / 0x7fffffff
        $s = 42;
        $rng = function () use (&$s): float {
            // Use bitwise math that stays within 0x7fffffff like the JS `& 0x7fffffff`.
            // JS numbers are float64; the product fits exactly in a double (< 2^53).
            $s = (int) fmod($s * 1103515245 + 12345, 4294967296.0);
            if ($s < 0) {
                $s += 4294967296;
            }
            $s = $s & 0x7fffffff;
            return $s / 0x7fffffff;
        };

        $products = self::products();
        $sales = [];
        $now = new \DateTime();
        $code = 1000;
        $count = 32;

        for ($i = 0; $i < $count; $i++) {
            $dayBack = (int) floor($rng() * 14);
            $d = clone $now;
            $d->modify("-{$dayBack} day");
            $d->setTime(8 + (int) floor($rng() * 12), (int) floor($rng() * 60), 0);

            $itemCount = 1 + (int) floor($rng() * 4);
            $items = [];
            $used = [];
            for ($j = 0; $j < $itemCount; $j++) {
                $p = $products[(int) floor($rng() * count($products))];
                $guard = 0;
                while (in_array($p['id'], $used, true) && $guard++ < 5) {
                    $p = $products[(int) floor($rng() * count($products))];
                }
                $used[] = $p['id'];
                $qty = 1 + (int) floor($rng() * 4);
                $items[] = [
                    'productId' => $p['id'],
                    'name' => $p['name'],
                    'sku' => $p['sku'],
                    'price' => $p['price'],
                    'qty' => $qty,
                ];
            }

            $subtotal = 0.0;
            foreach ($items as $it) {
                $subtotal += $it['price'] * $it['qty'];
            }
            $discount = $rng() > 0.7 ? round($subtotal * 0.05 * 100) / 100 : 0;
            $total = round(($subtotal - $discount) * 100) / 100;
            $payment = self::PAYMENTS[(int) floor($rng() * count(self::PAYMENTS))];
            $tendered = $payment === 'cash' ? ceil($total / 10) * 10 : $total;
            $change = round(($tendered - $total) * 100) / 100;

            $code += 1;
            $sales[] = [
                'id' => $code,
                'code' => 'V-'.str_pad((string) $code, 6, '0', STR_PAD_LEFT),
                'items' => $items,
                'subtotal' => round($subtotal * 100) / 100,
                'discount' => $discount,
                'total' => $total,
                'payment' => $payment,
                'tendered' => $tendered,
                'change' => $change,
                'operator' => self::OPERATORS[(int) floor($rng() * count(self::OPERATORS))],
                'status' => $rng() > 0.95 ? 'refunded' : 'completed',
                'createdAt' => $d->format('Y-m-d\TH:i:s.000\Z'),
            ];
        }

        usort($sales, fn ($a, $b) => strtotime($b['createdAt']) <=> strtotime($a['createdAt']));

        return $sales;
    }

    /** Currently-open cash session (mirrors buildCashSession). @return array<string,mixed> */
    public static function cashSession(): array
    {
        $opened = new \DateTime();
        $opened->setTime(8, 0, 0);

        $mk = function (int $hoursAfter): string {
            return (new \DateTime())->setTime(8, 0, 0)
                ->modify("+{$hoursAfter} hour")
                ->format('Y-m-d\TH:i:s.000\Z');
        };

        return [
            'id' => 1,
            'openingAmount' => 200,
            'openedAt' => $opened->format('Y-m-d\TH:i:s.000\Z'),
            'closedAt' => null,
            'operator' => self::OPERATORS[0],
            'status' => 'open',
            'closingAmount' => null,
            'movements' => [
                ['id' => 1, 'type' => 'suprimento', 'amount' => 100, 'note' => 'Reforço de troco', 'createdAt' => $mk(2)],
                ['id' => 2, 'type' => 'sangria', 'amount' => 300, 'note' => 'Retirada para banco', 'createdAt' => $mk(5)],
            ],
        ];
    }
}
