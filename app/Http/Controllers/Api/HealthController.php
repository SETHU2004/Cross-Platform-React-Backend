<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;


class HealthController extends Controller {
public function index(){ return ['ok'=>true,'ts'=>now()->toDateTimeString()]; }
}