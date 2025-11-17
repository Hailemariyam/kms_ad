<?php

namespace App\Http\Controllers;

use App\Actions\Employee\GetHomeEmployeesIndexAction;
use App\Actions\Gallery\GetGalleryIndexAction;
use App\Actions\HeroSlide\GetHeroSlidesAction;
use App\Http\Resources\EmployeeCollection;
use App\Http\Resources\GalleryCollection;
use App\Http\Resources\HeroSlide\HeroSlideCollection;
use Illuminate\Routing\Controller;
use Inertia\Inertia;

class HomeController extends Controller
{
    public function index(

        GetHomeEmployeesIndexAction $getHomeEmployeesIndexAction,
        GetGalleryIndexAction $getGalleryIndexAction,

    ) {
        $request = request();

        return Inertia::render('Home', [
            'employees' => new EmployeeCollection($getHomeEmployeesIndexAction->getIndexData($request)['success'] ? $getHomeEmployeesIndexAction->getIndexData($request)['employees'] : collect()),
            'gallery' => new GalleryCollection($getGalleryIndexAction->getIndexData($request)['success'] ? $getGalleryIndexAction->getIndexData($request)['gallery'] : collect()),

        ]);
    }
    //    
}
