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
        while ($i <= 13) {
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
        $i = 14;
        while ($i <= 16) {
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
        $i = 17;
        while ($i <= 20) {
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
        $i = 21;
        while ($i <= 23) {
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
        $i = 24;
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
        // keuangan
        $group = "Keuangan";
        $i = 26;
        while ($i <= 29) {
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
        $i = 30;
        while ($i <= 31) {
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
        $i = 32;
        while ($i <= 37) {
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
        $i = 38;
        while ($i <= 41) {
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
        $i = 42;
        while ($i <= 48) {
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
        $i = 49;
        while ($i <= 51) {
            array_push($menus, [
                "menu_name" => $data[$i]['name'],
                "menu_icon" => $data[$i]['android_icon'],
                "url" => $data[$i]['navigation_to']
            ]);
            $i++;
        }
        array_unshift($menus, [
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
}
