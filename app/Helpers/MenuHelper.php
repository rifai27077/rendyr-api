<?php

namespace App\Helpers;

class MenuHelper
{

    private static $owner = [
        ['Bisnis & Kasir', 8],
        ['Produk', 14],
        ['Bahan Baku & Resep', 18],
        ['Penjualan', 22],
        ['Keanggotaan & Pemasaran', 25],
        ['Produksi & Split Printer', 27],
        ['Keuangan', 31],
        ['Self Service Order', 33],
        ['Laporan', 39],
        ['Outlet', 44],
        ['pengaturan', 51],
        ['Lainnya', 53]
    ];

    private static $admin = [
        ['Bisnis & Kasir', 7],
        ['Produk', 13],
        ['Bahan Baku & Resep', 17],
        ['Penjualan', 21],
        ['Keanggotaan & Pemasaran', 24],
        ['Produksi & Split Printer', 26],
        ['Keuangan', 29],
        ['Self Service Order', 31],
        ['Laporan', 37],
        ['Outlet', 41],
        ['pengaturan', 48],
        ['Lainnya', 50]
    ];

    private static $cashier = [
        ['Bisnis & Kasir', 6],
        ['Produk', 8],
        ['Keuangan', 9],
        ['pengaturan', 10],
        ['Lainnya', 12]
    ];

    private static $staff = [
        ['Bisnis & Kasir', 1],
        ['Lainnya', 3]
    ];

    private static $productionStaff = [
        ['Bisnis & Kasir', 0],
        ['Produksi & Split Printer', 1],
        ['Lainnya', 3]
    ];

    public static function transformAndroid($data, $id)
    {
        $group = "";
        $menus = [];
        $arr = [];
        // dashboard
        $i = 0;
        $group = "Dashboard";
        if ($id == 1) {
            array_push($menus, [
                "menu_name" => $data[$i]['name'],
                "menu_icon" => $data[$i]['android_icon'],
                "url" => $data[$i]['navigation_to']
            ]);
            array_unshift($menus, [
                "menu_name" => "Central Dashboard",
                "menu_icon" => "@drawable/ic_home",
                "url" => "/company-page/"
            ]);
            array_push($arr, [
                "group" => $group,
                "menu" => $menus,
            ]);
        }
        $menus = [];
        // bisnis & kasir
        $group = "Bisnis & Kasir";
        $i = 1;
        while ($i <= 8) {
            array_push($menus, [
                "menu_name" => $data[$i]['name'],
                "menu_icon" => $data[$i]['android_icon'],
                "url" => $data[$i]['navigation_to']
            ]);
            $i++;
        }
        array_push($arr, [
            "group" => $group,
            "menu" => $menus,
        ]);
        $menus = [];
        // produk
        $group = "Produk";
        $i = 9;
        while ($i <= 14) {
            array_push($menus, [
                "menu_name" => $data[$i]['name'],
                "menu_icon" => $data[$i]['android_icon'],
                "url" => $data[$i]['navigation_to']
            ]);
            $i++;
        }
        array_push($arr, [
            "group" => $group,
            "menu" => $menus
        ]);
        $menus = [];
        // bahan baku
        $group = "Bahan Baku & Resep";
        $i = 15;
        while ($i <= 17) {
            array_push($menus, [
                "menu_name" => $data[$i]['name'],
                "menu_icon" => $data[$i]['android_icon'],
                "url" => $data[$i]['navigation_to']
            ]);
            $i++;
        }
        array_push($arr, [
            "group" => $group,
            "menu" => $menus
        ]);
        $menus = [];
        // sales
        $group = "Penjualan";
        $i = 18;
        while ($i <= 21) {
            array_push($menus, [
                "menu_name" => $data[$i]['name'],
                "menu_icon" => $data[$i]['android_icon'],
                "url" => $data[$i]['navigation_to']
            ]);
            $i++;
        }
        array_push($arr, [
            "group" => $group,
            "menu" => $menus
        ]);
        $menus = [];
        // membership
        $group = "Keanggotaan & Pemasaran";
        $i = 22;
        while ($i <= 24) {
            array_push($menus, [
                "menu_name" => $data[$i]['name'],
                "menu_icon" => $data[$i]['android_icon'],
                "url" => $data[$i]['navigation_to']
            ]);
            $i++;
        }
        array_push($arr, [
            "group" => $group,
            "menu" => $menus
        ]);
        $menus = [];
        // split printer
        $group = "Produksi & Split Printer";
        $i = 25;
        while ($i <= 26) {
            array_push($menus, [
                "menu_name" => $data[$i]['name'],
                "menu_icon" => $data[$i]['android_icon'],
                "url" => $data[$i]['navigation_to']
            ]);
            $i++;
        }
        array_push($arr, [
            "group" => $group,
            "menu" => $menus
        ]);
        $menus = [];
        // keuangan
        $group = "Keuangan";
        $i = 27;
        while ($i <= 30) {
            array_push($menus, [
                "menu_name" => $data[$i]['name'],
                "menu_icon" => $data[$i]['android_icon'],
                "url" => $data[$i]['navigation_to']
            ]);
            $i++;
        }
        array_push($arr, [
            "group" => $group,
            "menu" => $menus
        ]);
        $menus = [];
        // self service
        $group = "Self Service Order";
        $i = 31;
        while ($i <= 32) {
            array_push($menus, [
                "menu_name" => $data[$i]['name'],
                "menu_icon" => $data[$i]['android_icon'],
                "url" => $data[$i]['navigation_to']
            ]);
            $i++;
        }
        array_push($arr, [
            "group" => $group,
            "menu" => $menus
        ]);
        $menus = [];
        // laporan
        $group = "Laporan";
        $i = 33;
        while ($i <= 38) {
            array_push($menus, [
                "menu_name" => $data[$i]['name'],
                "menu_icon" => $data[$i]['android_icon'],
                "url" => $data[$i]['navigation_to']
            ]);
            $i++;
        }
        array_push($arr, [
            "group" => $group,
            "menu" => $menus
        ]);
        $menus = [];
        // outlet
        $group = "Outlet";
        $i = 39;
        while ($i <= 43) {
            array_push($menus, [
                "menu_name" => $data[$i]['name'],
                "menu_icon" => $data[$i]['android_icon'],
                "url" => $data[$i]['navigation_to']
            ]);
            $i++;
        }
        array_push($arr, [
            "group" => $group,
            "menu" => $menus
        ]);
        $menus = [];
        // pengaturan
        $group = "pengaturan";
        $i = 44;
        while ($i <= 50) {
            array_push($menus, [
                "menu_name" => $data[$i]['name'],
                "menu_icon" => $data[$i]['android_icon'],
                "url" => $data[$i]['navigation_to']
            ]);
            $i++;
        }
        array_push($arr, [
            "group" => $group,
            "menu" => $menus
        ]);
        $menus = [];
        // lainnya
        $group = "Lainnya";
        $i = 51;
        while ($i <= 52) {
            array_push($menus, [
                "menu_name" => $data[$i]['name'],
                "menu_icon" => $data[$i]['android_icon'],
                "url" => $data[$i]['navigation_to']
            ]);
            $i++;
        }
        array_push($menus, [
            "menu_name" => "Logout",
            "menu_icon" => "@drawable/ic_sign_out_alt_solid",
            "url" => "/log-out/"
        ]);
        array_push($arr, [
            "group" => $group,
            "menu" => $menus
        ]);
        return $arr;
    }

    public static function newTransformAndroid($data, $id)
    {
        $group = "";
        $menus = [];
        $arr = [];
        $i = 0;
        $loop = [];
        if ($id == Constant::$ROLE_OWNER) {
            $loop = MenuHelper::$owner;
            $group = "Dashboard";
            array_push($menus, [
                "menu_name" => $data[$i]['name'],
                "menu_icon" => $data[$i]['android_icon'],
                "url" => $data[$i]['navigation_to']
            ]);
            array_unshift($menus, [
                "menu_name" => "Central Dashboard",
                "menu_icon" => "@drawable/ic_home",
                "url" => "/company-page/"
            ]);
            array_push($arr, [
                "group" => $group,
                "menu" => $menus,
            ]);
            $menus = [];
            $i = 1;
        } else if ($id == Constant::$ROLE_CASHIER) {
            $loop = MenuHelper::$cashier;
        } else if ($id == Constant::$ROLE_STAFF) {
            $loop = MenuHelper::$staff;
        } else if ($id == Constant::$ROLE_PRODUCTION_STAFF) {
            $loop = MenuHelper::$productionStaff;
        } else if ($id == Constant::$ROLE_ADMIN) {
            $loop = MenuHelper::$admin;
        }
        foreach ($loop as $value) {
            $group = $value[0];
            while ($i <= $value[1]) {
                array_push($menus, [
                    "menu_name" => $data[$i]['name'],
                    "menu_icon" => $data[$i]['android_icon'],
                    "url" => $data[$i]['navigation_to']
                ]);
                $i++;
            }
            if ($group == 'Lainnya') {
                array_push($menus, [
                    "menu_name" => "Logout",
                    "menu_icon" => "@drawable/ic_sign_out_alt_solid",
                    "url" => "/log-out/"
                ]);
            }
            array_push($arr, [
                "group" => $group,
                "menu" => $menus,
            ]);
            $menus = [];
        }
        return $arr;
    }

    public static function transformWeb($data, $id)
    {
        $group = "";
        $menus = [];
        $arr = [];
        $i = 0;
        $loop = [];
        if ($id == Constant::$ROLE_OWNER) {
            $loop = MenuHelper::$owner;
            $group = "Dashboard";
            array_push($menus, [
                "menu_name" => $data[$i]['name'],
                "menu_icon" => $data[$i]['icon_url'],
                "url" => $data[$i]['navigation_to']
            ]);
            array_unshift($menus, [
                "menu_name" => "Central Dashboard",
                "menu_icon" => "fa-home",
                "url" => "/company-page/"
            ]);
            array_push($arr, [
                "group" => $group,
                "menu" => $menus,
            ]);
            $menus = [];
            $i = 1;
        } else if ($id == Constant::$ROLE_CASHIER) {
            $loop = MenuHelper::$cashier;
        } else if ($id == Constant::$ROLE_STAFF) {
            $loop = MenuHelper::$staff;
        } else if ($id == Constant::$ROLE_PRODUCTION_STAFF) {
            $loop = MenuHelper::$productionStaff;
        } else if ($id == Constant::$ROLE_ADMIN) {
            $loop = MenuHelper::$admin;
        }
        foreach ($loop as $value) {
            $group = $value[0];
            while ($i <= $value[1]) {
                array_push($menus, [
                    "menu_name" => $data[$i]['name'],
                    "menu_icon" => $data[$i]['icon_url'],
                    "url" => $data[$i]['navigation_to']
                ]);
                $i++;
            }
            if ($group == 'Lainnya') {
                array_push($menus, [
                    "menu_name" => "Logout",
                    "menu_icon" => "fa-sign-out-alt text-danger",
                    "url" => "/log-out/"
                ]);
            }
            array_push($arr, [
                "group" => $group,
                "menu" => $menus,
            ]);
            $menus = [];
        }
        return $arr;
    }

}
