<?php

use App\Models\GocBlog;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Request;


function get_meta_page_data()
{

    $currentRouteName = Route::currentRouteName();
    $currentUrl = Request::url();
    // dd($currentRouteName);
    // return $currentRouteName;
    $getLastSegment = function ($url) {
        return basename(parse_url($url, PHP_URL_PATH));
    };
    // return $getLastSegment;
    switch ($currentRouteName) {
            // Homepage Route
        case 'Index':
            $metaTitle = "Autism Knowledge and Resources | GodsOwnChild";
            $metaDescription = "Explore a wealth of Autism resources at GodsOwnChild. Our Autism knowledge hub offers expert articles, practical advice, and the latest research to support parents and care-givers of autistic children.";
            $metaKeywords = "Autism resources, autism knowledge, autism articles, autism support, parents of autistic children, autism community, special needs parenting, autism research, autism advice";
            // $metaCanonical = ;
            break;
            // Homepage ContactUs Route
        case 'homepage_contact':
            $metaTitle = "Autism Knowledge and Resources | GodsOwnChild";
            $metaDescription = "Explore a wealth of Autism resources at GodsOwnChild. Our Autism knowledge hub offers expert articles, practical advice, and the latest research to support parents and care-givers of autistic children.";
            $metaKeywords = "Autism resources, autism knowledge, autism articles, autism support, parents of autistic children, autism community, special needs parenting, autism research, autism advice";
            // $metaCanonical = ;
            break;
            // Homepage Shots Route
        case 'homepage_shorts':
            $metaTitle = "Autism Knowledge and Resources | GodsOwnChild";
            $metaDescription = "Explore a wealth of Autism resources at GodsOwnChild. Our Autism knowledge hub offers expert articles, practical advice, and the latest research to support parents and care-givers of autistic children.";
            $metaKeywords = "Autism resources, autism knowledge, autism articles, autism support, parents of autistic children, autism community, special needs parenting, autism research, autism advice";
            // $metaCanonical = ;
            break;
        case 'homepage_search_page':
            $metaTitle = "Autism Knowledge and Resources | GodsOwnChild";
            $metaDescription = "Explore a wealth of Autism resources at GodsOwnChild. Our Autism knowledge hub offers expert articles, practical advice, and the latest research to support parents and care-givers of autistic children.";
            $metaKeywords = "Autism resources, autism knowledge, autism articles, autism support, parents of autistic children, autism community, special needs parenting, autism research, autism advice";
            // $metaCanonical = ;
            break;
        case 'view_blogs':
            $blog_slug = $getLastSegment($currentUrl);
            // $id =  GocBlog::where('blog_slug',$blog_slug)->pluck('blog_id')->first();
            $title = GocBlog::where('blog_slug', $blog_slug)->pluck('blog_meta_title')->first();
            $metaTitle = $title . ' | GodsOwnChild';
            $metaDescription = GocBlog::where('blog_slug', $blog_slug)->pluck('blog_meta_description')->first();
            $metaKeywords = GocBlog::where('blog_slug', $blog_slug)->pluck('blog_meta_keywords')->first();
            // $metaCanonical = ;
            break;

        default :
        $metaTitle = "Autism Knowledge and Resources | GodsOwnChild";
        $metaDescription = "Explore a wealth of Autism resources at GodsOwnChild. Our Autism knowledge hub offers expert articles, practical advice, and the latest research to support parents and care-givers of autistic children.";
        $metaKeywords = "Autism resources, autism knowledge, autism articles, autism support, parents of autistic children, autism community, special needs parenting, autism research, autism advice";
        // $metaCanonical = ;
        break;

    }
    return [
        'title' => $metaTitle,
        'description' => $metaDescription,
        'keywords' => $metaKeywords
    ];
}
