<?php

 namespace Pbo\Marketplace;

 require_once('./payment.php');

 use Pbo\Marketplace\Payment;

 class qris extends payment {

    public function pay() {
        return "bayar via qris";
    }
 }