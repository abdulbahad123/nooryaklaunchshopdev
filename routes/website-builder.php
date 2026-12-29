<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebsiteBuilder\FrontendController;
use App\Http\Controllers\WebsiteBuilder\Admin\LoginController as WbAdminLoginController;
use App\Http\Controllers\WebsiteBuilder\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\WebsiteBuilder\Admin\LandingSettingsController;
use App\Http\Controllers\WebsiteBuilder\Admin\CustomerController;
use App\Http\Controllers\WebsiteBuilder\Admin\TemplateController;
use App\Http\Controllers\WebsiteBuilder\Admin\PackageController;
use App\Http\Controllers\WebsiteBuilder\Admin\StaffController;
use App\Http\Controllers\WebsiteBuilder\Admin\WbRoleController;
use App\Http\Controllers\WebsiteBuilder\Admin\WbPaymentGatewayController;
use App\Http\Controllers\WebsiteBuilder\Admin\WbDomainController;
use App\Http\Controllers\WebsiteBuilder\Admin\AgencyAccessController;
use App\Http\Controllers\WebsiteBuilder\User\BuilderController;

/*
|--------------------------------------------------------------------------
| Website Builder Product Suite Routes (100% Isolated Architecture)
|--------------------------------------------------------------------------
*/

$wbRoutesGroup = function () {
    // Public Landing Page, Template Showcase & Pricing (Ref Image 1 Match)
    Route::get('/', [FrontendController::class, 'index'])->name('index');
    Route::post('/contact-inquiry', [FrontendController::class, 'submitPublicContact'])->name('contact.submit');
    Route::get('/templates', [FrontendController::class, 'templates'])->name('templates');
    Route::get('/subscription-test', [\App\Http\Controllers\Admin\SubscriptionTestController::class, 'index']);
    Route::post('/subscription-test', [\App\Http\Controllers\Admin\SubscriptionTestController::class, 'execute']);
    Route::post('/subscription-test/execute', [\App\Http\Controllers\Admin\SubscriptionTestController::class, 'execute']);
    Route::get('/subscription_test', [\App\Http\Controllers\Admin\SubscriptionTestController::class, 'index']);
    Route::post('/subscription_test', [\App\Http\Controllers\Admin\SubscriptionTestController::class, 'execute']);
    Route::post('/subscription_test/execute', [\App\Http\Controllers\Admin\SubscriptionTestController::class, 'execute']);
    Route::get('/templates/digital_agency', [FrontendController::class, 'agencyTemplate'])->name('templates.digital_agency');
    Route::get('/templates/digital_agency/about', [FrontendController::class, 'agencyAbout'])->name('templates.digital_agency.about');
    Route::get('/templates/digital_agency/services', [FrontendController::class, 'agencyServices'])->name('templates.digital_agency.services');
    Route::get('/templates/digital_agency/contact', [FrontendController::class, 'agencyContact'])->name('templates.digital_agency.contact');
    Route::get('/templates/digital_agency/portfolio', [FrontendController::class, 'agencyPortfolio'])->name('templates.digital_agency.portfolio');
    Route::get('/templates/digital_agency/blogs', [FrontendController::class, 'agencyBlogs'])->name('templates.digital_agency.blogs');
    Route::get('/templates/digital_agency/blog/{id}', [FrontendController::class, 'agencyBlogDetail'])->name('templates.digital_agency.blog');
    Route::post('/templates/digital_agency/contact', [FrontendController::class, 'agencyContactSubmit'])->name('templates.digital_agency.contact.submit');
    Route::get('/templates/interior', [FrontendController::class, 'interiorTemplate'])->name('templates.interior');
    Route::get('/templates/interior/about', [FrontendController::class, 'interiorAbout'])->name('templates.interior.about');
    Route::get('/templates/interior/services', [FrontendController::class, 'interiorServices'])->name('templates.interior.services');
    Route::get('/templates/interior/contact', [FrontendController::class, 'interiorContact'])->name('templates.interior.contact');
    Route::get('/templates/interior/portfolio', [FrontendController::class, 'interiorPortfolio'])->name('templates.interior.portfolio');
    Route::get('/templates/interior/blogs', [FrontendController::class, 'interiorBlogs'])->name('templates.interior.blogs');
    Route::get('/templates/interior/blog/{id}', [FrontendController::class, 'interiorBlogDetail'])->name('templates.interior.blog');
    Route::get('/templates/texigo', [FrontendController::class, 'texigoTemplate'])->name('templates.texigo');
    Route::get('/templates/texigo/about', [FrontendController::class, 'texigoAbout'])->name('templates.texigo.about');
    Route::get('/templates/texigo/services', [FrontendController::class, 'texigoServices'])->name('templates.texigo.services');
    Route::get('/templates/texigo/fleet', [FrontendController::class, 'texigoFleet'])->name('templates.texigo.fleet');
    Route::get('/templates/texigo/contact', [FrontendController::class, 'texigoContact'])->name('templates.texigo.contact');
    Route::post('/templates/texigo/contact', [FrontendController::class, 'agencyContactSubmit'])->name('templates.texigo.contact.submit');
    Route::post('/templates/texigo/book-ride', [FrontendController::class, 'texigoBookRide'])->name('templates.texigo.book_ride');
    Route::get('/templates/texigo/portfolio', [FrontendController::class, 'texigoPortfolio'])->name('templates.texigo.portfolio');
    Route::get('/templates/texigo/blogs', [FrontendController::class, 'texigoBlogs'])->name('templates.texigo.blogs');
    Route::get('/templates/texigo/blog/{id}', [FrontendController::class, 'texigoBlogDetail'])->name('templates.texigo.blog');
    Route::get('/templates/construction', [FrontendController::class, 'constructionTemplate'])->name('templates.construction');
    Route::get('/templates/construction/about', [FrontendController::class, 'constructionAbout'])->name('templates.construction.about');
    Route::get('/templates/construction/services', [FrontendController::class, 'constructionServices'])->name('templates.construction.services');
    Route::get('/templates/construction/contact', [FrontendController::class, 'constructionContact'])->name('templates.construction.contact');
    Route::get('/templates/construction/portfolio', [FrontendController::class, 'constructionPortfolio'])->name('templates.construction.portfolio');
    Route::get('/templates/construction/blogs', [FrontendController::class, 'constructionBlogs'])->name('templates.construction.blogs');
    Route::get('/templates/construction/blog/{id}', [FrontendController::class, 'constructionBlogDetail'])->name('templates.construction.blog');
    Route::get('/templates/evently', [FrontendController::class, 'eventlyTemplate'])->name('templates.evently');
    Route::get('/templates/evently/about', [FrontendController::class, 'eventlyAbout'])->name('templates.evently.about');
    Route::get('/templates/evently/services', [FrontendController::class, 'eventlyServices'])->name('templates.evently.services');
    Route::get('/templates/evently/portfolio', [FrontendController::class, 'eventlyPortfolio'])->name('templates.evently.portfolio');
    Route::get('/templates/evently/contact', [FrontendController::class, 'eventlyContact'])->name('templates.evently.contact');
    Route::get('/templates/evently/blogs', [FrontendController::class, 'eventlyBlogs'])->name('templates.evently.blogs');
    Route::get('/templates/evently/blog/{id}', [FrontendController::class, 'eventlyBlogDetail'])->name('templates.evently.blog');

    // Real Estate (EliteNest) Demo Template
    Route::get('/templates/real-estate', [FrontendController::class, 'realEstateTemplate'])->name('templates.real_estate');
    Route::get('/templates/real-estate/about', [FrontendController::class, 'realEstateAbout'])->name('templates.real_estate.about');
    Route::get('/templates/real-estate/services', [FrontendController::class, 'realEstateServices'])->name('templates.real_estate.services');
    Route::get('/templates/real-estate/portfolio', [FrontendController::class, 'realEstatePortfolio'])->name('templates.real_estate.portfolio');
    Route::get('/templates/real-estate/contact', [FrontendController::class, 'realEstateContact'])->name('templates.real_estate.contact');
    Route::get('/templates/real-estate/blogs', [FrontendController::class, 'realEstateBlogs'])->name('templates.real_estate.blogs');
    Route::get('/templates/real-estate/blog/{id}', [FrontendController::class, 'realEstateBlogDetail'])->name('templates.real_estate.blog');
    Route::get('/templates/real-estate/property/{index}', [FrontendController::class, 'realEstatePropertyDetail'])->name('templates.real_estate.property');
    Route::get('/templates/real-estate/land/{index}', [FrontendController::class, 'realEstateLandDetail'])->name('templates.real_estate.land');
    Route::post('/templates/real-estate/book-visit', [FrontendController::class, 'realEstateBookVisit'])->name('templates.real_estate.book_visit');
    Route::post('/templates/real-estate/contact', [FrontendController::class, 'agencyContactSubmit'])->name('templates.real_estate.contact.submit');

    // Salon & Spa (GlowStudio) Demo Template
    Route::get('/templates/salon-spa', [FrontendController::class, 'salonSpaTemplate'])->name('templates.salon_spa');
    Route::get('/templates/salon-spa/about', [FrontendController::class, 'salonSpaAbout'])->name('templates.salon_spa.about');
    Route::get('/templates/salon-spa/services', [FrontendController::class, 'salonSpaServices'])->name('templates.salon_spa.services');
    Route::get('/templates/salon-spa/portfolio', [FrontendController::class, 'salonSpaPortfolio'])->name('templates.salon_spa.portfolio');
    Route::get('/templates/salon-spa/contact', [FrontendController::class, 'salonSpaContact'])->name('templates.salon_spa.contact');
    Route::get('/templates/salon-spa/blogs', [FrontendController::class, 'salonSpaBlogs'])->name('templates.salon_spa.blogs');
    Route::get('/templates/salon-spa/blog/{id}', [FrontendController::class, 'salonSpaBlogDetail'])->name('templates.salon_spa.blog');
    Route::post('/templates/salon-spa/book-appointment', [FrontendController::class, 'salonSpaBookAppointment'])->name('templates.salon_spa.book_appointment');
    Route::post('/templates/salon-spa/contact', [FrontendController::class, 'agencyContactSubmit'])->name('templates.salon_spa.contact.submit');

    // Gym & Fitness (FitZone) Demo Template
    Route::get('/templates/gym-fitness', [FrontendController::class, 'gymFitnessTemplate'])->name('templates.gym_fitness');
    Route::get('/templates/gym-fitness/about', [FrontendController::class, 'gymFitnessAbout'])->name('templates.gym_fitness.about');
    Route::get('/templates/gym-fitness/services', [FrontendController::class, 'gymFitnessServices'])->name('templates.gym_fitness.services');
    Route::get('/templates/gym-fitness/portfolio', [FrontendController::class, 'gymFitnessPortfolio'])->name('templates.gym_fitness.portfolio');
    Route::get('/templates/gym-fitness/contact', [FrontendController::class, 'gymFitnessContact'])->name('templates.gym_fitness.contact');
    Route::get('/templates/gym-fitness/blogs', [FrontendController::class, 'gymFitnessBlogs'])->name('templates.gym_fitness.blogs');
    Route::get('/templates/gym-fitness/blog/{id}', [FrontendController::class, 'gymFitnessBlogDetail'])->name('templates.gym_fitness.blog');
    Route::post('/templates/gym-fitness/join-trial', [FrontendController::class, 'gymFitnessJoinTrial'])->name('templates.gym_fitness.join_trial');
    Route::post('/templates/gym-fitness/contact', [FrontendController::class, 'agencyContactSubmit'])->name('templates.gym_fitness.contact.submit');

    // Doctor & Healthcare (CarePlus) Demo Template
    Route::get('/templates/doctor-clinic', [FrontendController::class, 'doctorClinicTemplate'])->name('templates.doctor_clinic');
    Route::get('/templates/doctor-clinic/about', [FrontendController::class, 'doctorClinicAbout'])->name('templates.doctor_clinic.about');
    Route::get('/templates/doctor-clinic/services', [FrontendController::class, 'doctorClinicServices'])->name('templates.doctor_clinic.services');
    Route::get('/templates/doctor-clinic/portfolio', [FrontendController::class, 'doctorClinicPortfolio'])->name('templates.doctor_clinic.portfolio');
    Route::get('/templates/doctor-clinic/contact', [FrontendController::class, 'doctorClinicContact'])->name('templates.doctor_clinic.contact');
    Route::get('/templates/doctor-clinic/blogs', [FrontendController::class, 'doctorClinicBlogs'])->name('templates.doctor_clinic.blogs');
    Route::get('/templates/doctor-clinic/blog/{id}', [FrontendController::class, 'doctorClinicBlogDetail'])->name('templates.doctor_clinic.blog');
    Route::post('/templates/doctor-clinic/book-appointment', [FrontendController::class, 'doctorClinicBookAppointment'])->name('templates.doctor_clinic.book_appointment');
    Route::post('/templates/doctor-clinic/contact', [FrontendController::class, 'agencyContactSubmit'])->name('templates.doctor_clinic.contact.submit');

    // Finance Theme (Financia)
    Route::get('/templates/finance', [FrontendController::class, 'financeTemplate'])->name('templates.finance');
    Route::get('/templates/finance/loan/{slug}', [FrontendController::class, 'financeLoanDetail'])->name('templates.finance.loan');
    Route::get('/templates/finance/about', [FrontendController::class, 'financeAbout'])->name('templates.finance.about');
    Route::get('/templates/finance/services', [FrontendController::class, 'financeServices'])->name('templates.finance.services');
    Route::get('/templates/finance/portfolio', [FrontendController::class, 'financePortfolio'])->name('templates.finance.portfolio');
    Route::get('/templates/finance/contact', [FrontendController::class, 'financeContact'])->name('templates.finance.contact');
    Route::get('/templates/finance/blogs', [FrontendController::class, 'financeBlogs'])->name('templates.finance.blogs');
    Route::get('/templates/finance/blog/{id}', [FrontendController::class, 'financeBlogDetail'])->name('templates.finance.blog');
    Route::post('/templates/finance/apply-loan', [FrontendController::class, 'financeApplyLoan'])->name('templates.finance.apply_loan');
    Route::post('/templates/finance/contact', [FrontendController::class, 'agencyContactSubmit'])->name('templates.finance.contact.submit');

    Route::post('/templates/purchase', [FrontendController::class, 'processTemplatePurchase'])->name('templates.purchase');

    // Backward Compatibility Redirects & Route Aliases
    Route::get('/templates/design-agency', function() { return redirect()->route('website-builder.templates.digital_agency'); })->name('templates.design-agency');
    Route::get('/templates/design-agency/about', function() { return redirect()->route('website-builder.templates.digital_agency.about'); })->name('templates.design-agency.about');
    Route::get('/templates/design-agency/contact', function() { return redirect()->route('website-builder.templates.digital_agency.contact'); })->name('templates.design-agency.contact');
    Route::get('/templates/design-agency/portfolio', function() { return redirect()->route('website-builder.templates.digital_agency.portfolio'); })->name('templates.design-agency.portfolio');
    Route::get('/templates/design-agency/blogs', function() { return redirect()->route('website-builder.templates.digital_agency.blogs'); })->name('templates.design-agency.blogs');
    Route::post('/templates/design-agency/contact', [FrontendController::class, 'agencyContactSubmit'])->name('templates.design-agency.contact.submit');

    Route::get('/checkout', [FrontendController::class, 'checkoutPage'])->name('checkout');
    Route::post('/checkout/process', [FrontendController::class, 'processCheckout'])->name('checkout.process');
    Route::post('/checkout/client-sync', [FrontendController::class, 'syncCustomerFromClient'])->name('checkout.client-sync');
    Route::post('/checkout/send-otp', [FrontendController::class, 'sendOtp'])->name('checkout.send-otp');
    Route::post('/checkout/verify-otp', [FrontendController::class, 'verifyOtp'])->name('checkout.verify-otp');
    Route::post('/checkout/check-subdomain', [FrontendController::class, 'checkSubdomainAvailability'])->name('checkout.check-subdomain');

    Route::get('/pricing', [FrontendController::class, 'pricing'])->name('pricing');
    Route::get('/login', [FrontendController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [FrontendController::class, 'processLogin'])->name('login.submit');
    Route::get('/forgot-password', [FrontendController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('/forgot-password', [FrontendController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/reset-password/{token}', [FrontendController::class, 'showResetPasswordForm'])->name('password.reset');
    Route::post('/reset-password', [FrontendController::class, 'resetPassword'])->name('password.update');
    Route::get('/logout', [FrontendController::class, 'logout'])->name('logout');
    Route::get('/secret-login', [FrontendController::class, 'secretLogin'])->name('secret-login');
    Route::get('/demo-admin/{template?}', [FrontendController::class, 'demoAdminAccess'])->name('demo-admin');

    // Dedicated DesignAGENCY Template Admin Dashboard (Isolated)
    Route::get('/agency-admin', [\App\Http\Controllers\WebsiteBuilder\AgencyAdminController::class, 'dashboard'])->name('agency-admin.index');
    Route::get('/agency-admin/home', [\App\Http\Controllers\WebsiteBuilder\AgencyAdminController::class, 'homePage'])->name('agency-admin.home');
    Route::get('/agency-admin/about', [\App\Http\Controllers\WebsiteBuilder\AgencyAdminController::class, 'aboutPage'])->name('agency-admin.about');
    Route::get('/agency-admin/services', [\App\Http\Controllers\WebsiteBuilder\AgencyAdminController::class, 'servicesPage'])->name('agency-admin.services');
    Route::post('/agency-admin/services', [\App\Http\Controllers\WebsiteBuilder\AgencyAdminController::class, 'updateServices'])->name('agency-admin.services.update');
    Route::get('/agency-admin/contact', [\App\Http\Controllers\WebsiteBuilder\AgencyAdminController::class, 'contactPage'])->name('agency-admin.contact');
    Route::get('/agency-admin/footer', [\App\Http\Controllers\WebsiteBuilder\AgencyAdminController::class, 'footerPage'])->name('agency-admin.footer');
    Route::get('/agency-admin/footer-cta', [\App\Http\Controllers\WebsiteBuilder\AgencyAdminController::class, 'footerCtaPage'])->name('agency-admin.footer-cta');
    Route::get('/agency-admin/counter', [\App\Http\Controllers\WebsiteBuilder\AgencyAdminController::class, 'counterPage'])->name('agency-admin.counter');
    Route::get('/agency-admin/events', [\App\Http\Controllers\WebsiteBuilder\AgencyAdminController::class, 'eventsPage'])->name('agency-admin.events');
    Route::get('/agency-admin/real-estate', [\App\Http\Controllers\WebsiteBuilder\AgencyAdminController::class, 'realEstatePage'])->name('agency-admin.real_estate');
    Route::get('/agency-admin/real-estate/item', [\App\Http\Controllers\WebsiteBuilder\AgencyAdminController::class, 'realEstateItemForm'])->name('agency-admin.real_estate.item');
    Route::post('/agency-admin/real-estate/item', [\App\Http\Controllers\WebsiteBuilder\AgencyAdminController::class, 'saveRealEstateItem'])->name('agency-admin.real_estate.item.save');
    Route::delete('/agency-admin/real-estate/item', [\App\Http\Controllers\WebsiteBuilder\AgencyAdminController::class, 'deleteRealEstateItem'])->name('agency-admin.real_estate.item.delete');
    Route::get('/agency-admin/salon-spa', [\App\Http\Controllers\WebsiteBuilder\AgencyAdminController::class, 'salonSpaPage'])->name('agency-admin.salon_spa');
    Route::get('/agency-admin/salon-spa/item', [\App\Http\Controllers\WebsiteBuilder\AgencyAdminController::class, 'salonSpaItemForm'])->name('agency-admin.salon_spa.item');
    Route::post('/agency-admin/salon-spa/item', [\App\Http\Controllers\WebsiteBuilder\AgencyAdminController::class, 'saveSalonSpaItem'])->name('agency-admin.salon_spa.item.save');
    Route::delete('/agency-admin/salon-spa/item', [\App\Http\Controllers\WebsiteBuilder\AgencyAdminController::class, 'deleteSalonSpaItem'])->name('agency-admin.salon_spa.item.delete');
    Route::get('/agency-admin/gym-fitness', [\App\Http\Controllers\WebsiteBuilder\AgencyAdminController::class, 'gymFitnessPage'])->name('agency-admin.gym_fitness');
    Route::get('/agency-admin/gym-fitness/item', [\App\Http\Controllers\WebsiteBuilder\AgencyAdminController::class, 'gymFitnessItemForm'])->name('agency-admin.gym_fitness.item');
    Route::post('/agency-admin/gym-fitness/item', [\App\Http\Controllers\WebsiteBuilder\AgencyAdminController::class, 'saveGymFitnessItem'])->name('agency-admin.gym_fitness.item.save');
    Route::delete('/agency-admin/gym-fitness/item', [\App\Http\Controllers\WebsiteBuilder\AgencyAdminController::class, 'deleteGymFitnessItem'])->name('agency-admin.gym_fitness.item.delete');
    Route::get('/agency-admin/doctor-clinic', [\App\Http\Controllers\WebsiteBuilder\AgencyAdminController::class, 'doctorClinicPage'])->name('agency-admin.doctor_clinic');
    Route::get('/agency-admin/doctor-clinic/item', [\App\Http\Controllers\WebsiteBuilder\AgencyAdminController::class, 'doctorClinicItemForm'])->name('agency-admin.doctor_clinic.item');
    Route::post('/agency-admin/doctor-clinic/item', [\App\Http\Controllers\WebsiteBuilder\AgencyAdminController::class, 'saveDoctorClinicItem'])->name('agency-admin.doctor_clinic.item.save');
    Route::delete('/agency-admin/doctor-clinic/item', [\App\Http\Controllers\WebsiteBuilder\AgencyAdminController::class, 'deleteDoctorClinicItem'])->name('agency-admin.doctor_clinic.item.delete');
    Route::get('/agency-admin/finance', [\App\Http\Controllers\WebsiteBuilder\AgencyAdminController::class, 'financePage'])->name('agency-admin.finance');
    Route::get('/agency-admin/finance/item', [\App\Http\Controllers\WebsiteBuilder\AgencyAdminController::class, 'financeItemForm'])->name('agency-admin.finance.item');
    Route::post('/agency-admin/finance/item', [\App\Http\Controllers\WebsiteBuilder\AgencyAdminController::class, 'saveFinanceItem'])->name('agency-admin.finance.item.save');
    Route::delete('/agency-admin/finance/item', [\App\Http\Controllers\WebsiteBuilder\AgencyAdminController::class, 'deleteFinanceItem'])->name('agency-admin.finance.item.delete');
    Route::get('/agency-admin/section-item', [\App\Http\Controllers\WebsiteBuilder\AgencyAdminController::class, 'sectionItemForm'])->name('agency-admin.section_item');
    Route::post('/agency-admin/section-item', [\App\Http\Controllers\WebsiteBuilder\AgencyAdminController::class, 'saveSectionItem'])->name('agency-admin.section_item.save');
    Route::delete('/agency-admin/section-item', [\App\Http\Controllers\WebsiteBuilder\AgencyAdminController::class, 'deleteSectionItem'])->name('agency-admin.section_item.delete');
    Route::get('/agency-admin/testimonials', [\App\Http\Controllers\WebsiteBuilder\AgencyAdminController::class, 'testimonialsPage'])->name('agency-admin.testimonials');
    Route::get('/agency-admin/portfolio', [\App\Http\Controllers\WebsiteBuilder\AgencyAdminController::class, 'portfolioPage'])->name('agency-admin.portfolio');
    Route::post('/agency-admin/portfolio', [\App\Http\Controllers\WebsiteBuilder\AgencyAdminController::class, 'updatePortfolio'])->name('agency-admin.portfolio.update');
    Route::get('/agency-admin/custom-domain', [\App\Http\Controllers\WebsiteBuilder\AgencyAdminController::class, 'customDomainPage'])->name('agency-admin.custom-domain');
    Route::post('/agency-admin/custom-domain', [\App\Http\Controllers\WebsiteBuilder\AgencyAdminController::class, 'submitCustomDomainRequest'])->name('agency-admin.custom-domain.submit');
    Route::get('/agency-admin/whatsapp', [\App\Http\Controllers\WebsiteBuilder\AgencyAdminController::class, 'whatsappPage'])->name('agency-admin.whatsapp');
    Route::get('/agency-admin/blogs', [\App\Http\Controllers\WebsiteBuilder\AgencyAdminController::class, 'blogsPage'])->name('agency-admin.blogs');
    Route::post('/agency-admin/blogs', [\App\Http\Controllers\WebsiteBuilder\AgencyAdminController::class, 'updateBlogs'])->name('agency-admin.blogs.update');
    Route::get('/agency-admin/inquiries', [\App\Http\Controllers\WebsiteBuilder\AgencyAdminController::class, 'inquiriesPage'])->name('agency-admin.inquiries');
    Route::delete('/agency-admin/inquiries/{id}', [\App\Http\Controllers\WebsiteBuilder\AgencyAdminController::class, 'deleteInquiry'])->name('agency-admin.inquiries.delete');
    Route::get('/agency-admin/form-settings', [\App\Http\Controllers\WebsiteBuilder\AgencyAdminController::class, 'formSettingsPage'])->name('agency-admin.form-settings');
    Route::get('/agency-admin/recurring-warning', [\App\Http\Controllers\WebsiteBuilder\AgencyAdminController::class, 'recurringWarningPage'])->name('agency-admin.recurring-warning');
    Route::post('/agency-admin/recurring-warning', [\App\Http\Controllers\WebsiteBuilder\AgencyAdminController::class, 'updateRecurringWarning'])->name('agency-admin.recurring-warning.update');
    Route::get('/agency-admin/subscription', [\App\Http\Controllers\WebsiteBuilder\AgencyAdminController::class, 'subscriptionPage'])->name('agency-admin.subscription');
    Route::get('/agency-admin/renew', [\App\Http\Controllers\WebsiteBuilder\AgencyAdminController::class, 'subscriptionPage'])->name('agency-admin.renew');
    Route::post('/agency-admin/subscription/renew', [\App\Http\Controllers\WebsiteBuilder\AgencyAdminController::class, 'processRenewal'])->name('agency-admin.subscription.renew');
    Route::post('/agency-admin/renew', [\App\Http\Controllers\WebsiteBuilder\AgencyAdminController::class, 'processRenewal']);
    Route::post('/agency-admin', [\App\Http\Controllers\WebsiteBuilder\AgencyAdminController::class, 'update'])->name('agency-admin.update');
    Route::get('/agency-admin/logout', [\App\Http\Controllers\WebsiteBuilder\AgencyAdminController::class, 'logout'])->name('agency-admin.logout');
    Route::post('/agency-admin/logout', [\App\Http\Controllers\WebsiteBuilder\AgencyAdminController::class, 'logout']);

    // Super Admin Management Panel Authentication & Modules
    Route::prefix('admin')->name('admin.')->group(function () {
        // Direct /admin route -> Redirects to Super Admin Login Page
        Route::get('/', function() {
            if (\Illuminate\Support\Facades\Auth::guard('admin')->check()) {
                return redirect()->route('website-builder.admin.dashboard');
            }
            return redirect()->route('website-builder.admin.login');
        })->name('index');

        // Authentication & Auto-Login Routes
        Route::get('/login', [WbAdminLoginController::class, 'login'])->name('login');
        Route::get('/auto-login', function () { return redirect()->route('website-builder.admin.login'); })->name('auto-login');
        Route::post('/login', [WbAdminLoginController::class, 'authenticate'])->name('authenticate');
        Route::get('/sso-login', [WbAdminLoginController::class, 'ssoLogin'])->name('sso-login');
        Route::get('/sso_login', [WbAdminLoginController::class, 'ssoLogin'])->name('sso_login');
        Route::post('/logout', [WbAdminLoginController::class, 'logout'])->name('logout');

        // Protected Super Admin Routes (Requires Login to access /admin/dashboard)
        Route::middleware([\App\Http\Middleware\WbSuperAdminAuth::class])->group(function () {
            Route::get('/subscription-test', [\App\Http\Controllers\Admin\SubscriptionTestController::class, 'index'])->name('subscription.test');
            Route::post('/subscription-test/execute', [\App\Http\Controllers\Admin\SubscriptionTestController::class, 'execute'])->name('subscription.test.execute');
            Route::get('/subscription_test', [\App\Http\Controllers\Admin\SubscriptionTestController::class, 'index']);
            Route::post('/subscription_test', [\App\Http\Controllers\Admin\SubscriptionTestController::class, 'execute']);
            Route::post('/subscription_test/execute', [\App\Http\Controllers\Admin\SubscriptionTestController::class, 'execute']);
            Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

            // Step 2: Dynamic Data & Color Management
            Route::get('/landing-settings', [LandingSettingsController::class, 'edit'])->name('landing-settings.edit');
            Route::post('/landing-settings', [LandingSettingsController::class, 'update'])->name('landing-settings.update');

            // Theme Forms API Settings
            Route::get('/theme-forms', [LandingSettingsController::class, 'themeFormsPage'])->name('theme-forms');
            Route::post('/theme-forms', [LandingSettingsController::class, 'updateThemeForms'])->name('theme-forms.update');

            // Step 3: Customer Directory & Secret Login
            Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
            Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');
            Route::post('/customers/approve-payment/{purchaseId}', [CustomerController::class, 'approvePayment'])->name('customers.approve-payment');
            Route::get('/customers/{id}/secret-login', [CustomerController::class, 'secretLogin'])->name('customers.secret-login');
            Route::post('/customers/{id}/extra-limits', [CustomerController::class, 'updateExtraLimits'])->name('customers.extra-limits');
            Route::post('/customers/{id}/toggle-suspend', [CustomerController::class, 'toggleSuspend'])->name('customers.toggle-suspend');
            Route::delete('/customers/{id}', [CustomerController::class, 'destroy'])->name('customers.destroy');

            // Step 4: Template Management & Counts
            Route::get('/templates', [TemplateController::class, 'index'])->name('templates.index');
            Route::post('/templates', [TemplateController::class, 'store'])->name('templates.store');
            Route::match(['put', 'post'], '/templates/{id}', [TemplateController::class, 'update'])->name('templates.update');
            Route::patch('/templates/{id}/toggle', [TemplateController::class, 'toggleStatus'])->name('templates.toggle');
            Route::delete('/templates/{id}', [TemplateController::class, 'destroy'])->name('templates.destroy');

            // Step 5: Package Management (Starter, Pro, Business)
            Route::get('/packages', [PackageController::class, 'index'])->name('packages.index');
            Route::post('/packages', [PackageController::class, 'store'])->name('packages.store');
            Route::put('/packages/{id}', [PackageController::class, 'update'])->name('packages.update');
            Route::delete('/packages/{id}', [PackageController::class, 'destroy'])->name('packages.destroy');

            // Website Builder Limits (Task 3)
            Route::get('/limits', [\App\Http\Controllers\WebsiteBuilder\Admin\LimitsController::class, 'index'])->name('limits.index');
            Route::post('/limits/defaults', [\App\Http\Controllers\WebsiteBuilder\Admin\LimitsController::class, 'updateDefaults'])->name('limits.update-defaults');
            Route::post('/limits/whitelabel', [\App\Http\Controllers\WebsiteBuilder\Admin\LimitsController::class, 'updateWhitelabel'])->name('limits.update-whitelabel');

            // Step 6: Staff Management & Permissions
            Route::get('/staff', [StaffController::class, 'index'])->name('staff.index');
            Route::post('/staff', [StaffController::class, 'store'])->name('staff.store');
            Route::delete('/staff/{id}', [StaffController::class, 'destroy'])->name('staff.destroy');
            
            // Roles & Permissions
            Route::get('/roles', [WbRoleController::class, 'index'])->name('roles.index');
            Route::post('/roles', [WbRoleController::class, 'store'])->name('roles.store');
            Route::post('/roles/{id}/permissions', [WbRoleController::class, 'updatePermissions'])->name('roles.permissions');
            Route::delete('/roles/{id}', [WbRoleController::class, 'destroy'])->name('roles.destroy');

            // Payment Gateways (Razorpay)
            Route::get('/payment-gateways', [WbPaymentGatewayController::class, 'index'])->name('payment-gateways.index');
            Route::post('/payment-gateways', [WbPaymentGatewayController::class, 'update'])->name('payment-gateways.update');
            Route::post('/payment-gateways/razorpay/verify', [WbPaymentGatewayController::class, 'verifyRazorpay'])->name('payment-gateways.razorpay.verify');

            // Custom Domains & Subdomains Requests
            Route::get('/domains', [WbDomainController::class, 'index'])->name('domains.index');
            Route::post('/domains/{id}/status', [WbDomainController::class, 'updateStatus'])->name('domains.status');
            Route::delete('/domains/{id}', [WbDomainController::class, 'destroy'])->name('domains.delete');
            Route::post('/domains/{id}/delete', [WbDomainController::class, 'destroy']);

            // Step 7: Agency Access / Authorized SaaS Products Card (Ref Image 2 Match)
            Route::get('/agency-access', [AgencyAccessController::class, 'index'])->name('agency-access');
            Route::get('/recurring-warning', [LandingSettingsController::class, 'recurringWarningPage'])->name('recurring-warning');
            Route::post('/recurring-warning', [LandingSettingsController::class, 'updateRecurringWarning'])->name('recurring-warning.update');

            // Mail Server (SMTP) Settings
            Route::get('/mail-server', [\App\Http\Controllers\WebsiteBuilder\Admin\MailServerController::class, 'edit'])->name('mail-server.edit');
            Route::post('/mail-server', [\App\Http\Controllers\WebsiteBuilder\Admin\MailServerController::class, 'update'])->name('mail-server.update');
            Route::post('/mail-server/test', [\App\Http\Controllers\WebsiteBuilder\Admin\MailServerController::class, 'testMail'])->name('mail-server.test');

            // Contact Submitted (Inquiries)
            Route::get('/inquiries', [\App\Http\Controllers\WebsiteBuilder\Admin\InquiryController::class, 'index'])->name('inquiries.index');
            Route::delete('/inquiries/{id}', [\App\Http\Controllers\WebsiteBuilder\Admin\InquiryController::class, 'destroy'])->name('inquiries.destroy');
        });
    });

    // Tenant Customer Dashboard & Drag-and-Drop Page Builder
    Route::prefix('user')->name('user.')->group(function () {
        Route::get('/dashboard', [BuilderController::class, 'dashboard'])->name('dashboard');
        Route::get('/pages', [BuilderController::class, 'pages'])->name('pages.index');
        Route::post('/pages', [BuilderController::class, 'storePage'])->name('pages.store');
        Route::get('/pages/{id}/editor', [BuilderController::class, 'editor'])->name('pages.editor');
        Route::post('/sections/{id}/update', [BuilderController::class, 'updateSection'])->name('sections.update');
    });

    // Live Website Subdomain Launch Routes (Ref Prompt Match)
    Route::get('/{subdomain}', [FrontendController::class, 'viewSubdomainSite'])->name('subdomain.site');
    Route::get('/{subdomain}/about', [FrontendController::class, 'viewSubdomainAbout'])->name('subdomain.about');
    Route::get('/{subdomain}/contact', [FrontendController::class, 'viewSubdomainContact'])->name('subdomain.contact');
    Route::get('/{subdomain}/portfolio', [FrontendController::class, 'viewSubdomainPortfolio'])->name('subdomain.portfolio');
    Route::get('/{subdomain}/services', [FrontendController::class, 'viewSubdomainServices'])->name('subdomain.services');
    Route::get('/{subdomain}/fleet', [FrontendController::class, 'viewSubdomainFleet'])->name('subdomain.fleet');
    Route::get('/{subdomain}/blogs', [FrontendController::class, 'viewSubdomainBlogs'])->name('subdomain.blogs');
    Route::get('/{subdomain}/blog/{id}', [FrontendController::class, 'viewSubdomainBlog'])->name('subdomain.blog');
    Route::get('/{subdomain}/property/{index}', [FrontendController::class, 'viewSubdomainPropertyDetail'])->name('subdomain.property');
    Route::get('/{subdomain}/land/{index}', [FrontendController::class, 'viewSubdomainLandDetail'])->name('subdomain.land');
    Route::get('/templates/digital_agency/policy/{slug}', [FrontendController::class, 'agencyPolicy'])->name('templates.digital_agency.policy');
    Route::get('/templates/interior/policy/{slug}', [FrontendController::class, 'agencyPolicy'])->name('templates.interior.policy');
    Route::get('/templates/texigo/policy/{slug}', [FrontendController::class, 'agencyPolicy'])->name('templates.texigo.policy');
    Route::get('/templates/construction/policy/{slug}', [FrontendController::class, 'agencyPolicy'])->name('templates.construction.policy');
    Route::get('/templates/evently/policy/{slug}', [FrontendController::class, 'agencyPolicy'])->name('templates.evently.policy');
    Route::get('/templates/real-estate/policy/{slug}', [FrontendController::class, 'agencyPolicy'])->name('templates.real_estate.policy');
    Route::get('/templates/salon-spa/policy/{slug}', [FrontendController::class, 'agencyPolicy'])->name('templates.salon_spa.policy');
    Route::get('/templates/gym-fitness/policy/{slug}', [FrontendController::class, 'agencyPolicy'])->name('templates.gym_fitness.policy');
    Route::get('/templates/doctor-clinic/policy/{slug}', [FrontendController::class, 'agencyPolicy'])->name('templates.doctor_clinic.policy');
    Route::get('/templates/finance/policy/{slug}', [FrontendController::class, 'agencyPolicy'])->name('templates.finance.policy');
    Route::get('/{subdomain}/policy/{slug}', [FrontendController::class, 'viewSubdomainPolicy'])->name('subdomain.policy');
};


// 1. Primary path-prefixed routes (agency.com/website-builder/horizon)
Route::prefix('website-builder')->name('website-builder.')->group($wbRoutesGroup);

// 2. Subdomain & Custom Domain routes
$currentReqHost = strtolower(str_replace('www.', '', request()->getHost() ?: ($_SERVER['HTTP_HOST'] ?? '')));
$currentReqHost = preg_replace('/:\d+$/', '', $currentReqHost);
$isWbResolvedGlobal = !empty(request()->attributes->get('wb_custom_domain_resolved')) || (app()->bound('wb_custom_domain_resolved') && app('wb_custom_domain_resolved'));
$isLsCustomDomain = !$isWbResolvedGlobal && (!empty(request()->attributes->get('is_launchshop_custom_domain')) || (function_exists('isLaunchShopCustomDomain') && isLaunchShopCustomDomain($currentReqHost)));
$isWbAgencyDomain = !empty(isWbAgencyCustomDomain($currentReqHost)) && !str_starts_with($currentReqHost, 'launchshop.') && !str_starts_with($currentReqHost, 'ecombuilder.') && !str_starts_with($currentReqHost, 'ecom-builder.') && !$isLsCustomDomain;
$isWbProductHost = str_starts_with($currentReqHost, 'websitebuilder.') || str_starts_with($currentReqHost, 'website-builder.') || str_contains($currentReqHost, 'websitebuilder.') || str_contains($currentReqHost, 'website-builder.');
$isCheckoutHost = str_starts_with($currentReqHost, 'checkout.');

if ($isCheckoutHost) {
    Route::get('/', function() {
        if (\Illuminate\Support\Facades\Route::has('website-builder.checkout')) {
            return redirect()->route('website-builder.checkout', request()->query());
        }
        return redirect()->to('/website-builder/checkout?' . http_build_query(request()->query()));
    });
}

if ($isWbAgencyDomain) {
    Route::get('/', [FrontendController::class, 'viewCustomDomainSite'])->name('custom-domain.site');
    Route::get('/about', [FrontendController::class, 'viewCustomDomainAbout'])->name('custom-domain.about');
    Route::get('/contact', [FrontendController::class, 'viewCustomDomainContact'])->name('custom-domain.contact');
    Route::get('/portfolio', [FrontendController::class, 'viewCustomDomainPortfolio'])->name('custom-domain.portfolio');
    Route::get('/blogs', [FrontendController::class, 'viewCustomDomainBlogs'])->name('custom-domain.blogs');
    Route::get('/blog/{id}', [FrontendController::class, 'viewCustomDomainBlog'])->name('custom-domain.blog');
    Route::get('/policy/{slug}', [FrontendController::class, 'viewCustomDomainPolicy'])->name('custom-domain.policy');
}

if ($isWbProductHost || $isWbAgencyDomain || $isCheckoutHost) {
    Route::name('wb-subdomain.')->group($wbRoutesGroup);
}
