<?php

require_once __DIR__ . '/classes/payment/fawry/sandbox/Payment.php';
require_once __DIR__ . '/classes/payment/fawry/live/Payment.php';
require_once __DIR__ . '/classes/payment/strip/live/Payment.php';
require_once __DIR__ . '/classes/payment/strip/sandbox/Payment.php';
require_once __DIR__ . '/classes/payment/fawry/live/Report.php';

require_once __DIR__ . '/shapes/calsses/Circle.php';
require_once __DIR__ . '/shapes/calsses/oval.php';
require_once __DIR__ . '/shapes/calsses/polygon.php';
require_once __DIR__ . '/shapes/calsses/rectangle.php';
require_once __DIR__ . '/shapes/calsses/square.php';
require_once __DIR__ . '/shapes/calsses/triangle.php';


use Classes\Payment\Fawry\Sandbox\Payment as FawrySandboxPayment;
use Classes\Payment\Fawry\Live\Payment as FawryLivePayment;
use Classes\Payment\Strip\Live\Payment as StripLivePayment;
use Classes\Payment\Strip\Sandbox\Payment as StripSandboxPayment;

use Classes\Payment\Fawry\Live\Report;


use shapes\calsses\Circle ;// as circle;
use shapes\calsses\oval ;//as oval;
use Shapes\Calsses\Polygon;// as polygon;
use Shapes\Calsses\Rectangle;// as rectangle;
use Shapes\Calsses\Square ;//as square;
use Shapes\Calsses\Triangle ;//as triangle;


circle::area();
circle::volume();
circle::perimeterova();

oval::area();
oval::volume();
oval::perimeterova();

polygon::area();
polygon::volume();
polygon::perimeterova();

rectangle::area();
rectangle::volume();
rectangle::perimeterova();

square::area();
square::volume();
square::perimeterova();

triangle::area();
triangle::volume();
triangle::perimeterova();









FawrySandboxPayment::init();
FawryLivePayment::init();

StripLivePayment::init();
StripSandboxPayment::init();

FawryLivePayment::pay();

FawryLivePayment::success();

FawryLivePayment::fail();

FawryLivePayment::refund();

Report::monthly();