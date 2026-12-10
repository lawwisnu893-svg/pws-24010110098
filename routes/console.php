<?php
use Illuminate\Support\Facades\Artisan;
Artisan::command('app:about-api',function(){$this->info('PWS REST API Province, City, District');})->purpose('Identitas API praktikum.');