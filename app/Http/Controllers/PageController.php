<?php

namespace App\Http\Controllers;

use App\Services\AgencyData;

class PageController extends Controller
{
    /**
     * Display the About Us page.
     */
    public function about()
    {
        return view('pages.about');
    }

    /**
     * Display the Services overview page.
     */
    public function services()
    {
        $services = AgencyData::services();

        return view('pages.services', compact('services'));
    }

    /**
     * Display an individual Service page.
     */
    public function serviceShow(string $slug)
    {
        $service = AgencyData::findService($slug);

        if (! $service) {
            abort(404);
        }

        $relatedServices = AgencyData::relatedServices($service);

        return view('pages.service-detail', compact('service', 'relatedServices'));
    }

    /**
     * Display the Portfolio page.
     */
    public function portfolio()
    {
        return view('pages.portfolio');
    }

    /**
     * Display the Case Studies page.
     */
    public function caseStudies()
    {
        return view('pages.case-studies');
    }

    /**
     * Display the Pricing / Packages page.
     */
    public function pricing()
    {
        return view('pages.pricing');
    }

    /**
     * Display the Industries We Serve page.
     */
    public function industries()
    {
        $industries = AgencyData::industries();

        return view('pages.industries', compact('industries'));
    }

    /**
     * Display the Contact Us page.
     */
    public function contact()
    {
        $services = AgencyData::services();

        return view('pages.contact', compact('services'));
    }

    /**
     * Display the Free Consultation page.
     */
    public function consultation()
    {
        $services = AgencyData::services();

        return view('pages.consultation', compact('services'));
    }

    /**
     * Display the Thank You page.
     */
    public function thankYou()
    {
        return view('pages.thank-you');
    }

    /**
     * Display the Privacy Policy page.
     */
    public function privacyPolicy()
    {
        return view('pages.privacy-policy');
    }

    /**
     * Display the Terms & Conditions page.
     */
    public function terms()
    {
        return view('pages.terms');
    }

    /**
     * Display the Disclaimer page.
     */
    public function disclaimer()
    {
        return view('pages.disclaimer');
    }
}
