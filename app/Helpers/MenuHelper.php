<?php

namespace App\Helpers;

class MenuHelper
{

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
                "menu_icon" => "@drawable/ic_home"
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
        while ($i <= 7) {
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
        $i = 8;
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
        while ($i <= 18) {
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
        $i = 19;
        while ($i <= 22) {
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
        $i = 23;
        while ($i <= 25) {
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
        $i = 26;
        while ($i <= 27) {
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
        $i = 28;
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
        while ($i <= 33) {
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
        $i = 34;
        while ($i <= 39) {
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
        $i = 40;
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
        while ($i <= 49) {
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
        $i = 50;
        while ($i <= 51) {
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
        return $arr;
    }
}
