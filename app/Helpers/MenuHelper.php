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
                "menu_icon" => $data[$i]['android_icon']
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
                "menu_icon" => $data[$i]['android_icon']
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
                "menu_icon" => $data[$i]['android_icon']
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
                "menu_icon" => $data[$i]['android_icon']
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
        $i = 19;
        while ($i <= 21) {
            array_push($menus, [
                "menu_name" => $data[$i]['name'],
                "menu_icon" => $data[$i]['android_icon']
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
        $i = 22;
        while ($i <= 23) {
            array_push($menus, [
                "menu_name" => $data[$i]['name'],
                "menu_icon" => $data[$i]['android_icon']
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
        $i = 24;
        while ($i <= 26) {
            array_push($menus, [
                "menu_name" => $data[$i]['name'],
                "menu_icon" => $data[$i]['android_icon']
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
        $i = 27;
        while ($i <= 29) {
            array_push($menus, [
                "menu_name" => $data[$i]['name'],
                "menu_icon" => $data[$i]['android_icon']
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
        $i = 30;
        while ($i <= 35) {
            array_push($menus, [
                "menu_name" => $data[$i]['name'],
                "menu_icon" => $data[$i]['android_icon']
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
        $i = 36;
        while ($i <= 39) {
            array_push($menus, [
                "menu_name" => $data[$i]['name'],
                "menu_icon" => $data[$i]['android_icon']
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
        $i = 40;
        while ($i <= 45) {
            array_push($menus, [
                "menu_name" => $data[$i]['name'],
                "menu_icon" => $data[$i]['android_icon']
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
        $i = 46;
        while ($i <= 47) {
            array_push($menus, [
                "menu_name" => $data[$i]['name'],
                "menu_icon" => $data[$i]['android_icon']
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
