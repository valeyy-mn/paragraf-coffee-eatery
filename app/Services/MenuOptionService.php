<?php

namespace App\Services;

use App\Models\Menu;
use Illuminate\Validation\ValidationException;

class MenuOptionService
{
    /** Konfigurasi pilihan dibuat berdasarkan kategori dan nama produk. */
    public function groups(Menu $menu): array
    {
        $category = mb_strtolower($menu->category?->name ?? '');
        $name = mb_strtolower($menu->name ?? '');
        $groups = [];
        $add = function ($id, $label, $required, $multiple, $options) use (&$groups) {
            $groups[] = compact('id', 'label', 'required', 'multiple', 'options');
        };
        $opts = fn(array $items) => array_map(fn($item) => ['label'=>$item[0], 'price'=>$item[1]], $items);
        $is = fn($needle) => str_contains($category, mb_strtolower($needle));
        $has = fn($needle) => str_contains($name, mb_strtolower($needle));
        $sugar = $opts([['Normal Sugar',0],['Extra Sugar',0],['Less Sugar',0]]);
        $sizeMilk = function ($prices) use ($add, $opts) {
            $add('cup_size','Ukuran Cup',true,false,$opts([['Medium',0],['Large',$prices[0]]]));
            $add('milk_type','Opsi Susu',true,false,$opts([['Normal Milk',0],['Oat Milk',0]]));
        };

        if ($is('rice bowl')) {
            $add('rice_extra','Extra Rice Bowl',false,true,$opts([['Extra Nasi',3000],['Extra Telur Dadar',5000],['Extra Telur Ceplok',5000],['Extra Chicken Katsu',20000]]));
        } elseif ($is('ramen')) {
            $add('ramen_variant','Varian',true,false,$opts([['Ayam',0],['Beef',3000]]));
            $add('ramen_extra','Extra Ramen',false,true,$opts([['Cabai Potong',2000],['Chili Oil',5000],['Telur',5000]]));
            $add('ramen_topping','Extra Topping Ramen',false,true,$opts([['Ayam',6000],['Beef',8000]]));
        } elseif ($is('fried rice') || $is('nasi goreng')) {
            $add('spice_level','Tingkat Kepedasan',true,false,$opts([['Extra Pedas',0],['Pedas',0],['Sedang',0],['Sedikit Pedas',0],['Tanpa Sambal',0]]));
            if (!$has('pattaya')) $add('fried_egg','Extra Telur',false,false,$opts([['Telur Ceplok',5000],['Telur Dadar',5000]]));
            $add('fried_extra','Extra Nasi Goreng',false,true,$opts([['Extra Kerupuk Udang',2000]]));
        } elseif ($is('bakmie') || $is('bakmi')) {
            $add('bakmie_extra','Extra Bakmie',false,true,$opts([['Kerupuk Pangsit',2000],['Kuah Bakmi',2000]]));
            $add('bakmie_topping','Extra Topping Bakmie',false,true,$opts([['Pangsit Goreng',5000]]));
        } elseif ($is('pasta') && !$has('mac and cheese') && !$has('macaroni and cheese')) {
            $add('pasta_type','Opsi Pasta',true,false,$opts([['Spaghetti',0],['Fettucine',0]]));
        } elseif ($is('teman ngopi')) {
            if ($has('churros')) $add('dipping_sauce','Dipping Sauce',true,true,$opts([['Matcha',0],['Mix',0],['Chocolate',0]]));
            elseif ($has('dimsum')) $add('dimsum_variant','Varian Dimsum',true,false,$opts([['Original',0],['Mentai',2000]]));
            elseif ($has('onion rings') || $has('risol mayo') || $has('lumpia') || $has('french fries')) $add('snack_dip','Dipping Snack',false,true,$opts([['Mayonnaise',2000],['Saus Tomat',2000],['Saus Pedas',2000]]));
            elseif ($has('cireng')) $add('cireng_dip','Extra Dipping Cireng',false,true,$opts([['Extra Saus Cireng',2000]]));
        } elseif ($is('indonesian flavor') || $is('espresso based')) {
            if (!$has('dirty latte')) {
                $sizeMilk([5000,6000]);
                $add('sugar_level','Level Gula',true,false,$sugar);
                $add('espresso_extra','Extra Espresso',false,true,$opts([['Extra 1 Shot',5000]]));
            }
        } elseif ($is('black coffee')) {
            if (!$has('espresso') && !$has('hot paragraf americano')) {
                if ($has('iced paragraf americano')) $add('black_coffee_size','Ukuran & Jenis Cup',true,false,$opts([['Medium Regular',0],['Medium Full Arabica',6000],['Large Regular',6000],['Large Full Arabica',14000]]));
                $add('espresso_extra','Extra Espresso',false,true,$opts([['Extra 1 Shot',5000]]));
            }
        } elseif ($is('filter coffee')) {
            $add('filter_variant','Varian',true,false,$opts([['Hot',0],['Iced',5000]]));
        } elseif ($is('matcha')) {
            if (!$has('hot matcha regular') && !$has('hot matcha premium') && !$has('ceremonial')) {
                $sizeMilk([8000,6000]);
            }
        } elseif ($is('milk based')) {
            $sizeMilk([6000,6000]);
            if (!$has('strawberry booster') && !$has('mango booster') && !$has('iced vanilla regal')) $add('sugar_level','Level Gula',true,false,$sugar);
        } elseif ($is('original paragraf') || $is('artisan tea') || $is('non milk')) {
            if (!$is('artisan tea') || !$has('hot')) $add('cup_size','Ukuran Cup',true,false,$opts([['Medium',0],['Large',6000]]));
            if (!$is('artisan tea') || !$has('hot')) $add('sugar_level','Level Gula',true,false,$sugar);
        }
        // Opsi yang dinonaktifkan admin/kasir tidak ditampilkan dan tidak bisa dipilih pelanggan.
        $disabled = $menu->option_config['disabled_options'] ?? [];
        foreach ($groups as &$group) {
            foreach ($group['options'] as &$option) {
                $option['disabled'] = in_array($group['id'].'|'.$option['label'], $disabled, true);
            }
            unset($option);
        }
        unset($group);
        return $groups;
    }

    /** Validasi pilihan berdasarkan konfigurasi server; harga browser tidak dipercaya. */
    public function resolve(Menu $menu, array $submitted): array
    {
        $groups = $this->groups($menu);
        $selected = [];
        $extra = 0;
        $sizeMilkAdjustment = null;
        foreach ($groups as $group) {
            $raw = $submitted[$group['id']] ?? null;
            $values = $group['multiple'] ? (is_array($raw) ? $raw : []) : ($raw === null || $raw === '' ? [] : [$raw]);
            if ($group['required'] && count($values) === 0) {
                throw ValidationException::withMessages(['options.'.$group['id'] => 'Pilihan '.$group['label'].' wajib diisi.']);
            }
            if (!$group['multiple'] && count($values) > 1) {
                throw ValidationException::withMessages(['options.'.$group['id'] => 'Pilih satu opsi untuk '.$group['label'].'.']);
            }
            foreach ($values as $value) {
                $option = collect($group['options'])->first(fn($o) => $o['label'] === $value);
                if (!$option || !empty($option['disabled'])) throw ValidationException::withMessages(['options.'.$group['id'] => 'Pilihan '.$group['label'].' tidak valid.']);
                $selected[] = ['group_id'=>$group['id'], 'group_label'=>$group['label'], 'label'=>$option['label'], 'price'=>(int)$option['price']];
                $extra += (int)$option['price'];
            }
        }
        $byGroup = collect($selected)->keyBy('group_id');
        if ($byGroup->has('cup_size') && $byGroup->has('milk_type')) {
            $size = $byGroup['cup_size']['label']; $milk = $byGroup['milk_type']['label'];
            $extra = 0;
            if (str_contains(mb_strtolower($menu->category?->name ?? ''), 'matcha')) {
                $extra = ($size === 'Large' ? 8000 : 0) + ($milk === 'Oat Milk' ? 6000 : 0) + ($size === 'Large' && $milk === 'Oat Milk' ? 2000 : 0);
            } elseif (str_contains(mb_strtolower($menu->category?->name ?? ''), 'milk based')) {
                $extra = ($size === 'Large' ? 6000 : 0) + ($milk === 'Oat Milk' ? 6000 : 0) + ($size === 'Large' && $milk === 'Oat Milk' ? 2000 : 0);
            } else {
                $extra = ($size === 'Large' ? 5000 : 0) + ($milk === 'Oat Milk' ? 6000 : 0) + ($size === 'Large' && $milk === 'Oat Milk' ? 2000 : 0);
            }
            foreach ($selected as &$chosen) {
                if ($chosen['group_id'] === 'cup_size') $chosen['price'] = $size === 'Large' ? (str_contains(mb_strtolower($menu->category?->name ?? ''), 'matcha') ? 8000 : (str_contains(mb_strtolower($menu->category?->name ?? ''), 'milk based') ? 6000 : 5000)) : 0;
                if ($chosen['group_id'] === 'milk_type') $chosen['price'] = $milk === 'Oat Milk' ? (($size === 'Large') ? (str_contains(mb_strtolower($menu->category?->name ?? ''), 'matcha') ? 8000 : 8000) : 6000) : 0;
            }
            unset($chosen);
        }
        return ['selected'=>$selected, 'price'=>(int)$menu->price + $extra];
    }
}
