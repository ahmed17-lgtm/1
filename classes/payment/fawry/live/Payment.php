<?php
namespace Classes\Payment\Fawry\Live;

class Payment
{
    public static function init()
    {
        echo '<p>I am init method in Payment class at Fawry live</p>';
    }

    public static function pay()
    {
        echo '<p>I am pay method in Payment class at Fawry live</p>';
    }

    public static function success()
    {
        echo '<p>I am success method in Payment class at Fawry live</p>';
    }
    public static function fail()
    {
        echo '<p>I am fail method in Payment class at Fawry live</p>';
    }
    public static function refund()
    {
        echo '<p>I am refund method in Payment class at Fawry live</p>';
    }
}