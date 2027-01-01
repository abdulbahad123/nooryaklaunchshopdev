<?php

namespace App\Models\WebsiteBuilder;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WbAgencySetting extends Model
{
    use HasFactory;

    protected $table = 'wb_agency_settings';

    protected $fillable = [
        'customer_id',
        'template_type',
        'site_title',
        'site_logo',
        'top_announcement',
        'email',
        'phone',
        'address',
        'hero_badge',
        'hero_title',
        'hero_subtitle',
        'hero_image',
        'primary_btn_text',
        'primary_btn_url',
        'secondary_btn_text',
        'secondary_btn_url',
        'client_warning_first_days',
        'client_warning_second_days',
        'client_warning_daily_days',
        'client_warning_message',
        'client_warning_status',
        'stats_data',
        'services_data',
        'portfolio_data',
        'testimonials_data',
        'about_hero_title',
        'about_hero_subtitle',
        'about_hero_image',
        'story_title',
        'story_text',
        'mission_vision_data',
        'team_members_data',
        'contact_title',
        'contact_subtitle',
        'contact_image',
        'faqs_data',
        'social_links',
        'otp_notice_image',
        'otp_notice_text',
        'footer_text',
        'footer_quick_links',
        'footer_legal_links',
        'google_map_api_key',
        'google_maps_api_key',
        'custom_domain',
        'custom_domain_status',
        'blogs_data',
        'logo_type',
        'header_logo',
        'footer_logo',
        'fare_calculator_data',
        'construction_data',
        'real_estate_data',
        'salon_spa_data',
        'gym_fitness_data',
        'doctor_clinic_data',
        'finance_data',
        'services_badge',
        'services_title',
        'services_subtitle',
        'portfolio_badge',
        'portfolio_title',
        'portfolio_subtitle',
        'portfolio_hero_image',
        'portfolio_primary_btn_text',
        'portfolio_primary_btn_url',
        'about_primary_btn_text',
        'about_primary_btn_url',
        'about_secondary_btn_text',
        'about_secondary_btn_url',
        'mission_title',
        'mission_text',
        'vision_title',
        'vision_text',
        'values_title',
        'values_text',
        'working_hours',
        'helpline_title',
        'helpline_desc',
        'helpline_btn_text',
        'helpline_btn_url',
        'cta_banner_badge',
        'cta_banner_title',
        'cta_banner_subtitle',
        'cta_banner_btn_text',
        'cta_banner_btn_url',
        'cta_banner_image',
        'team_badge',
        'team_title',
        'team_subtitle',
        'testimonials_badge',
        'testimonials_title',
        'testimonials_subtitle',
        'trust_bar_data',
        'impact_features_data',
        'events_data',
        'contact_bullets_data',
        'header_nav_links',
        'enable_call_btn',
        'call_phone_number',
        'call_btn_position',
        'enable_whatsapp_btn',
        'whatsapp_number',
        'whatsapp_btn_position',
        'whatsapp_default_msg',
        'whatsapp_header_title',
        'whatsapp_popup_message',
        'whatsapp_avatar_image',
        'whatsapp_icon',
        'whatsapp_presets_data',
        'recaptcha_site_key',
        'recaptcha_secret_key',
        'smtp_host',
        'smtp_port',
        'smtp_username',
        'smtp_password',
        'smtp_encryption',
        'contact_receiver_email',
        'contact_receiver_subject',
        'why_eyebrow',
        'why_script_text',
        'why_title',
        'why_desc',
        'why_image',
        'why_bullets_data',
        'event_highlight_badge',
        'event_highlight_title',
        'event_highlight_location',
        'event_highlight_date',
        'event_highlight_desc',
        'event_highlight_btn_text',
        'event_highlight_btn_url',
        'event_highlight_image',
        'event_highlight_attendees',
    ];

    protected $casts = [
        'enable_call_btn'       => 'boolean',
        'enable_whatsapp_btn'   => 'boolean',
    ];

    public static function safeJsonDecodeArray($value): array
    {
        if (is_array($value)) {
            return $value;
        }
        if (empty($value)) {
            return [];
        }
        if (is_string($value)) {
            $trimmed = trim($value);
            if ($trimmed === '' || $trimmed === 'null' || $trimmed === '[]') {
                return [];
            }
            $decoded = json_decode($trimmed, true);
            if (is_array($decoded)) {
                return $decoded;
            }
            if (is_string($decoded)) {
                $doubleDecoded = json_decode($decoded, true);
                if (is_array($doubleDecoded)) {
                    return $doubleDecoded;
                }
            }
            $unserialized = @unserialize($trimmed);
            if (is_array($unserialized)) {
                return $unserialized;
            }
        }
        return [];
    }

    public function setJsonArrayAttribute(string $key, $value): void
    {
        $arr = self::safeJsonDecodeArray($value);
        $encoded = json_encode($arr);
        $this->attributes[$key] = $encoded;

        if (in_array($key, self::$customFallbackKeys, true)) {
            $rawSocial = $this->attributes['social_links'] ?? parent::getAttribute('social_links');
            $social = self::safeJsonDecodeArray($rawSocial);
            if (!isset($social['_custom_fields']) || !is_array($social['_custom_fields'])) {
                $social['_custom_fields'] = [];
            }
            $social['_custom_fields'][$key] = $arr;
            $this->attributes['social_links'] = json_encode($social);
        }
    }

    public function getServicesDataAttribute($value): array
    {
        return self::safeJsonDecodeArray($value ?? ($this->attributes['services_data'] ?? null));
    }

    public function setServicesDataAttribute($value): void
    {
        $this->setJsonArrayAttribute('services_data', $value);
    }

    public function getStatsDataAttribute($value): array
    {
        $decoded = self::safeJsonDecodeArray($value ?? ($this->attributes['stats_data'] ?? null));
        if (empty($decoded)) {
            $rawSocial = parent::getAttribute('social_links');
            $social = self::safeJsonDecodeArray($rawSocial);
            if (!empty($social['_custom_fields']['stats_data'])) {
                $decoded = self::safeJsonDecodeArray($social['_custom_fields']['stats_data']);
            }
        }
        return $decoded;
    }

    public function setStatsDataAttribute($value): void
    {
        $this->setJsonArrayAttribute('stats_data', $value);
    }

    public function getPortfolioDataAttribute($value): array
    {
        return self::safeJsonDecodeArray($value ?? ($this->attributes['portfolio_data'] ?? null));
    }

    public function setPortfolioDataAttribute($value): void
    {
        $this->setJsonArrayAttribute('portfolio_data', $value);
    }

    public function getTestimonialsDataAttribute($value): array
    {
        return self::safeJsonDecodeArray($value ?? ($this->attributes['testimonials_data'] ?? null));
    }

    public function setTestimonialsDataAttribute($value): void
    {
        $this->setJsonArrayAttribute('testimonials_data', $value);
    }

    public function getMissionVisionDataAttribute($value): array
    {
        return self::safeJsonDecodeArray($value ?? ($this->attributes['mission_vision_data'] ?? null));
    }

    public function setMissionVisionDataAttribute($value): void
    {
        $this->setJsonArrayAttribute('mission_vision_data', $value);
    }

    public function getTeamMembersDataAttribute($value): array
    {
        return self::safeJsonDecodeArray($value ?? ($this->attributes['team_members_data'] ?? null));
    }

    public function setTeamMembersDataAttribute($value): void
    {
        $this->setJsonArrayAttribute('team_members_data', $value);
    }

    public function getFaqsDataAttribute($value): array
    {
        return self::safeJsonDecodeArray($value ?? ($this->attributes['faqs_data'] ?? null));
    }

    public function setFaqsDataAttribute($value): void
    {
        $this->setJsonArrayAttribute('faqs_data', $value);
    }

    public function getSocialLinksAttribute($value): array
    {
        return self::safeJsonDecodeArray($value ?? ($this->attributes['social_links'] ?? null));
    }

    public function setSocialLinksAttribute($value): void
    {
        $this->setJsonArrayAttribute('social_links', $value);
    }

    public function getFooterQuickLinksAttribute($value): array
    {
        return self::safeJsonDecodeArray($value ?? ($this->attributes['footer_quick_links'] ?? null));
    }

    public function setFooterQuickLinksAttribute($value): void
    {
        $this->setJsonArrayAttribute('footer_quick_links', $value);
    }

    public function getFooterLegalLinksAttribute($value): array
    {
        return self::safeJsonDecodeArray($value ?? ($this->attributes['footer_legal_links'] ?? null));
    }

    public function setFooterLegalLinksAttribute($value): void
    {
        $this->setJsonArrayAttribute('footer_legal_links', $value);
    }

    public function getBlogsDataAttribute($value): array
    {
        return self::safeJsonDecodeArray($value ?? ($this->attributes['blogs_data'] ?? null));
    }

    public function setBlogsDataAttribute($value): void
    {
        $this->setJsonArrayAttribute('blogs_data', $value);
    }

    public function getFareCalculatorDataAttribute($value): array
    {
        $decoded = self::safeJsonDecodeArray($value ?? ($this->attributes['fare_calculator_data'] ?? null));
        if (empty($decoded)) {
            $rawSocial = parent::getAttribute('social_links');
            $social = self::safeJsonDecodeArray($rawSocial);
            if (!empty($social['_custom_fields']['fare_calculator_data'])) {
                $decoded = self::safeJsonDecodeArray($social['_custom_fields']['fare_calculator_data']);
            }
        }
        return $decoded;
    }

    public function setFareCalculatorDataAttribute($value): void
    {
        $this->setJsonArrayAttribute('fare_calculator_data', $value);
    }

    public function getGoogleMapApiKeyAttribute(): ?string
    {
        return $this->resolveStoredGoogleMapApiKey();
    }

    public function getGoogleMapsApiKeyAttribute(): ?string
    {
        return $this->resolveStoredGoogleMapApiKey();
    }

    public function resolveStoredGoogleMapApiKey(): ?string
    {
        // 1. Direct model attribute (singular or plural column)
        $direct = $this->attributes['google_map_api_key'] ?? ($this->attributes['google_maps_api_key'] ?? null);
        if (!empty($direct)) {
            return trim($direct);
        }

        // 2. Inside fare_calculator_data JSON
        $fare = $this->fare_calculator_data;
        if (is_array($fare)) {
            $key = $fare['google_maps_api_key'] ?? ($fare['google_map_api_key'] ?? null);
            if (!empty($key)) {
                return trim($key);
            }
        }

        // 3. Inside social_links custom fields fallback
        $rawSocial = $this->getAttribute('social_links');
        $social = self::safeJsonDecodeArray($rawSocial);
        if (is_array($social) && isset($social['_custom_fields']) && is_array($social['_custom_fields'])) {
            $cf = $social['_custom_fields'];
            if (!empty($cf['google_map_api_key'])) {
                return trim($cf['google_map_api_key']);
            }
            if (!empty($cf['google_maps_api_key'])) {
                return trim($cf['google_maps_api_key']);
            }
            if (isset($cf['fare_calculator_data']) && is_array($cf['fare_calculator_data'])) {
                $cfFare = $cf['fare_calculator_data'];
                if (!empty($cfFare['google_maps_api_key'])) {
                    return trim($cfFare['google_maps_api_key']);
                }
                if (!empty($cfFare['google_map_api_key'])) {
                    return trim($cfFare['google_map_api_key']);
                }
            }
        }

        return null;
    }

    public function setGoogleMapApiKeyAttribute($value): void
    {
        $this->syncStoredGoogleMapApiKey($value);
    }

    public function setGoogleMapsApiKeyAttribute($value): void
    {
        $this->syncStoredGoogleMapApiKey($value);
    }

    public function syncStoredGoogleMapApiKey($value): void
    {
        $val = !empty($value) ? trim($value) : null;
        $this->attributes['google_map_api_key'] = $val;
        $this->attributes['google_maps_api_key'] = $val;

        // Also sync into fare_calculator_data array
        $rawFare = $this->getAttribute('fare_calculator_data');
        $calc = self::safeJsonDecodeArray($rawFare);
        if (!is_array($calc)) {
            $calc = [];
        }
        $calc['google_map_api_key'] = $val ?? '';
        $calc['google_maps_api_key'] = $val ?? '';
        $this->attributes['fare_calculator_data'] = json_encode($calc);

        // Also sync into social_links custom fields as fallback
        $rawSocial = $this->getAttribute('social_links');
        $social = self::safeJsonDecodeArray($rawSocial);
        if (!is_array($social)) {
            $social = [];
        }
        if (!isset($social['_custom_fields']) || !is_array($social['_custom_fields'])) {
            $social['_custom_fields'] = [];
        }
        $social['_custom_fields']['google_map_api_key'] = $val ?? '';
        $social['_custom_fields']['google_maps_api_key'] = $val ?? '';
        $this->attributes['social_links'] = json_encode($social);
    }

    public function getConstructionDataAttribute($value): array
    {
        return self::safeJsonDecodeArray($value ?? ($this->attributes['construction_data'] ?? null));
    }

    public function setConstructionDataAttribute($value): void
    {
        $this->setJsonArrayAttribute('construction_data', $value);
    }

    public function getRealEstateDataAttribute($value): array
    {
        $decoded = self::safeJsonDecodeArray($value ?? ($this->attributes['real_estate_data'] ?? null));
        if (empty($decoded)) {
            $rawSocial = parent::getAttribute('social_links');
            $social = self::safeJsonDecodeArray($rawSocial);
            if (!empty($social['_custom_fields']['real_estate_data'])) {
                $decoded = self::safeJsonDecodeArray($social['_custom_fields']['real_estate_data']);
            }
        }
        return $decoded;
    }

    public function setRealEstateDataAttribute($value): void
    {
        $this->setJsonArrayAttribute('real_estate_data', $value);
    }

    public function getSalonSpaDataAttribute($value): array
    {
        $decoded = self::safeJsonDecodeArray($value ?? ($this->attributes['salon_spa_data'] ?? null));
        if (empty($decoded)) {
            $rawSocial = parent::getAttribute('social_links');
            $social = self::safeJsonDecodeArray($rawSocial);
            if (!empty($social['_custom_fields']['salon_spa_data'])) {
                $decoded = self::safeJsonDecodeArray($social['_custom_fields']['salon_spa_data']);
            }
        }
        return $decoded;
    }

    public function setSalonSpaDataAttribute($value): void
    {
        $this->setJsonArrayAttribute('salon_spa_data', $value);
    }

    public function getGymFitnessDataAttribute($value): array
    {
        $decoded = self::safeJsonDecodeArray($value ?? ($this->attributes['gym_fitness_data'] ?? null));
        if (empty($decoded)) {
            $rawSocial = parent::getAttribute('social_links');
            $social = self::safeJsonDecodeArray($rawSocial);
            if (!empty($social['_custom_fields']['gym_fitness_data'])) {
                $decoded = self::safeJsonDecodeArray($social['_custom_fields']['gym_fitness_data']);
            }
        }
        return $decoded;
    }

    public function setGymFitnessDataAttribute($value): void
    {
        $this->setJsonArrayAttribute('gym_fitness_data', $value);
    }

    public function getDoctorClinicDataAttribute($value): array
    {
        $decoded = self::safeJsonDecodeArray($value ?? ($this->attributes['doctor_clinic_data'] ?? null));
        if (empty($decoded)) {
            $rawSocial = parent::getAttribute('social_links');
            $social = self::safeJsonDecodeArray($rawSocial);
            if (!empty($social['_custom_fields']['doctor_clinic_data'])) {
                $decoded = self::safeJsonDecodeArray($social['_custom_fields']['doctor_clinic_data']);
            }
        }
        return $decoded;
    }

    public function setDoctorClinicDataAttribute($value): void
    {
        $this->setJsonArrayAttribute('doctor_clinic_data', $value);
    }

    public function getFinanceDataAttribute($value): array
    {
        $decoded = self::safeJsonDecodeArray($value ?? ($this->attributes['finance_data'] ?? null));
        if (empty($decoded)) {
            $rawSocial = parent::getAttribute('social_links');
            $social = self::safeJsonDecodeArray($rawSocial);
            if (!empty($social['_custom_fields']['finance_data'])) {
                $decoded = self::safeJsonDecodeArray($social['_custom_fields']['finance_data']);
            }
        }
        return $decoded;
    }

    public function setFinanceDataAttribute($value): void
    {
        $this->setJsonArrayAttribute('finance_data', $value);
    }

    public function getTrustBarDataAttribute($value): array
    {
        return self::safeJsonDecodeArray($value ?? ($this->attributes['trust_bar_data'] ?? null));
    }

    public function setTrustBarDataAttribute($value): void
    {
        $this->setJsonArrayAttribute('trust_bar_data', $value);
    }

    public function getImpactFeaturesDataAttribute($value): array
    {
        $decoded = self::safeJsonDecodeArray($value ?? ($this->attributes['impact_features_data'] ?? null));
        if (empty($decoded)) {
            $rawSocial = parent::getAttribute('social_links');
            $social = self::safeJsonDecodeArray($rawSocial);
            if (!empty($social['_custom_fields']['impact_features_data'])) {
                $decoded = self::safeJsonDecodeArray($social['_custom_fields']['impact_features_data']);
            }
        }
        if (empty($decoded)) {
            return [
                ['title' => "Creative\nPlanning",     'icon' => 'fa-wand-magic-sparkles'],
                ['title' => "Dedicated\nSupport",     'icon' => 'fa-users-gear'],
                ['title' => "Customizable\nPackages", 'icon' => 'fa-box-open'],
                ['title' => "Seamless\nExecution",    'icon' => 'fa-heart'],
            ];
        }
        return $decoded;
    }

    public function setImpactFeaturesDataAttribute($value): void
    {
        $this->setJsonArrayAttribute('impact_features_data', $value);
    }

    public function getWhyBulletsDataAttribute($value): array
    {
        $decoded = self::safeJsonDecodeArray($value ?? ($this->attributes['why_bullets_data'] ?? null));
        if (empty($decoded)) {
            $rawSocial = parent::getAttribute('social_links');
            $social = self::safeJsonDecodeArray($rawSocial);
            if (!empty($social['_custom_fields']['why_bullets_data'])) {
                $decoded = self::safeJsonDecodeArray($social['_custom_fields']['why_bullets_data']);
            }
        }
        if (empty($decoded)) {
            return [
                ['icon' => 'fa-bullseye', 'text' => 'Personalized Planning'],
                ['icon' => 'fa-lightbulb', 'text' => 'Innovative Concepts'],
                ['icon' => 'fa-handshake', 'text' => 'Trusted Network'],
                ['icon' => 'fa-scale-balanced', 'text' => 'Stress-Free Execution'],
            ];
        }
        return $decoded;
    }

    public function setWhyBulletsDataAttribute($value): void
    {
        $this->setJsonArrayAttribute('why_bullets_data', $value);
    }

    public function getEventsDataAttribute($value): array
    {
        return self::safeJsonDecodeArray($value ?? ($this->attributes['events_data'] ?? null));
    }

    public function setEventsDataAttribute($value): void
    {
        $this->setJsonArrayAttribute('events_data', $value);
    }

    public function getContactBulletsDataAttribute($value): array
    {
        return self::safeJsonDecodeArray($value ?? ($this->attributes['contact_bullets_data'] ?? null));
    }

    public function setContactBulletsDataAttribute($value): void
    {
        $this->setJsonArrayAttribute('contact_bullets_data', $value);
    }

    public function getHeaderNavLinksAttribute($value): array
    {
        return self::safeJsonDecodeArray($value ?? ($this->attributes['header_nav_links'] ?? null));
    }

    public function setHeaderNavLinksAttribute($value): void
    {
        $this->setJsonArrayAttribute('header_nav_links', $value);
    }

    public function getWhatsappPresetsDataAttribute($value): array
    {
        return self::safeJsonDecodeArray($value ?? ($this->attributes['whatsapp_presets_data'] ?? null));
    }

    public function setWhatsappPresetsDataAttribute($value): void
    {
        $this->setJsonArrayAttribute('whatsapp_presets_data', $value);
    }

    public static array $customFallbackKeys = [
        'portfolio_badge', 'portfolio_title', 'portfolio_subtitle', 'portfolio_hero_image',
        'portfolio_primary_btn_text', 'portfolio_primary_btn_url',
        'cta_banner_badge', 'cta_banner_title', 'cta_banner_subtitle', 'cta_banner_btn_text',
        'cta_banner_btn_url', 'cta_banner_image',
        'testimonials_badge', 'testimonials_title', 'testimonials_subtitle',
        'working_hours', 'services_badge', 'services_title', 'services_subtitle',
        'about_primary_btn_text', 'about_primary_btn_url', 'about_secondary_btn_text', 'about_secondary_btn_url',
        'mission_title', 'mission_text', 'vision_title', 'vision_text', 'values_title', 'values_text',
        'helpline_title', 'helpline_desc', 'helpline_btn_text', 'helpline_btn_url',
        'team_badge', 'team_title', 'team_subtitle',
        'whatsapp_btn_position', 'whatsapp_default_msg', 'whatsapp_header_title',
        'whatsapp_popup_message', 'whatsapp_avatar_image', 'whatsapp_icon',
        'events_data', 'footer_quick_links', 'footer_legal_links', 'contact_bullets_data',
        'impact_features_data', 'trust_bar_data',
        'enable_call_btn', 'call_phone_number', 'call_btn_position',
        'enable_whatsapp_btn', 'whatsapp_number',
        'why_eyebrow', 'why_script_text', 'why_title', 'why_desc', 'why_image', 'why_bullets_data',
        'event_highlight_badge', 'event_highlight_title', 'event_highlight_location', 'event_highlight_date',
        'event_highlight_desc', 'event_highlight_btn_text', 'event_highlight_btn_url', 'event_highlight_image',
        'event_highlight_attendees',
        'stats_data', 'about_hero_image', 'hero_image',
        'fare_calculator_data', 'real_estate_data', 'salon_spa_data', 'gym_fitness_data', 'doctor_clinic_data', 'finance_data', 'google_map_api_key', 'google_maps_api_key',
        'smtp_host', 'smtp_port', 'smtp_username', 'smtp_password', 'smtp_encryption',
        'contact_receiver_email', 'contact_receiver_subject',
        'recaptcha_site_key', 'recaptcha_secret_key',
    ];

    public function getAttribute($key)
    {
        $value = parent::getAttribute($key);
        if ($value !== null && $value !== '') {
            return $value;
        }

        if (in_array($key, self::$customFallbackKeys, true)) {
            $rawSocial = parent::getAttribute('social_links');
            $social = self::safeJsonDecodeArray($rawSocial);
            if (isset($social['_custom_fields'][$key]) && $social['_custom_fields'][$key] !== null && $social['_custom_fields'][$key] !== '') {
                return $social['_custom_fields'][$key];
            }
        }

        return $value;
    }

    public function setAttribute($key, $value)
    {
        if (in_array($key, self::$customFallbackKeys, true)) {
            $rawSocial = $this->attributes['social_links'] ?? parent::getAttribute('social_links');
            $social = self::safeJsonDecodeArray($rawSocial);
            if (!isset($social['_custom_fields']) || !is_array($social['_custom_fields'])) {
                $social['_custom_fields'] = [];
            }
            $social['_custom_fields'][$key] = $value;
            $this->attributes['social_links'] = json_encode($social);
        }

        return parent::setAttribute($key, $value);
    }

    public function save(array $options = [])
    {
        self::ensureColumnsExist();

        // Safety guard: filter out any dirty attribute that does not exist physically as a column in wb_agency_settings
        try {
            $tableColumns = \Illuminate\Support\Facades\Schema::getColumnListing($this->getTable());
            if (!empty($tableColumns) && is_array($tableColumns)) {
                foreach (array_keys($this->attributes) as $attr) {
                    if (!in_array($attr, $tableColumns, true)) {
                        unset($this->attributes[$attr]);
                    }
                }
            }
        } catch (\Throwable $e) {}

        return parent::save($options);
    }

    public static function ensureColumnsExist(): void
    {
        try {
            if (!\Illuminate\Support\Facades\Schema::hasTable('wb_agency_settings')) {
                \Illuminate\Support\Facades\Schema::create('wb_agency_settings', function (\Illuminate\Database\Schema\Blueprint $table) {
                    $table->id();
                    $table->unsignedBigInteger('customer_id')->nullable()->index();
                    $table->string('template_type')->default('digital_agency')->nullable();
                    $table->text('google_map_api_key')->nullable();
                    $table->json('fare_calculator_data')->nullable();
                    $table->timestamps();
                });
            }

            if (\Illuminate\Support\Facades\Schema::hasTable('wb_agency_settings')) {
                \Illuminate\Support\Facades\Schema::table('wb_agency_settings', function (\Illuminate\Database\Schema\Blueprint $table) {
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'template_type')) {
                        $table->string('template_type')->default('digital_agency')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'site_title')) {
                        $table->string('site_title')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'site_logo')) {
                        $table->string('site_logo')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'top_announcement')) {
                        $table->text('top_announcement')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'email')) {
                        $table->string('email')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'phone')) {
                        $table->string('phone')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'address')) {
                        $table->text('address')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'google_map_api_key')) {
                        $table->text('google_map_api_key')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'hero_badge')) {
                        $table->string('hero_badge')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'hero_title')) {
                        $table->text('hero_title')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'client_warning_first_days')) {
                        $table->string('client_warning_first_days')->nullable()->default('30');
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'client_warning_second_days')) {
                        $table->string('client_warning_second_days')->nullable()->default('7');
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'client_warning_daily_days')) {
                        $table->string('client_warning_daily_days')->nullable()->default('3');
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'client_warning_message')) {
                        $table->text('client_warning_message')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'client_warning_status')) {
                        $table->string('client_warning_status')->nullable()->default('1');
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'hero_subtitle')) {
                        $table->text('hero_subtitle')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'hero_image')) {
                        $table->string('hero_image')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'primary_btn_text')) {
                        $table->string('primary_btn_text')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'primary_btn_url')) {
                        $table->string('primary_btn_url')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'secondary_btn_text')) {
                        $table->string('secondary_btn_text')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'secondary_btn_url')) {
                        $table->string('secondary_btn_url')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'stats_data')) {
                        $table->json('stats_data')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'services_data')) {
                        $table->json('services_data')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'portfolio_data')) {
                        $table->json('portfolio_data')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'testimonials_data')) {
                        $table->json('testimonials_data')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'about_hero_title')) {
                        $table->string('about_hero_title')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'about_hero_subtitle')) {
                        $table->text('about_hero_subtitle')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'story_title')) {
                        $table->string('story_title')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'story_text')) {
                        $table->text('story_text')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'mission_vision_data')) {
                        $table->json('mission_vision_data')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'team_members_data')) {
                        $table->json('team_members_data')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'contact_title')) {
                        $table->string('contact_title')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'contact_subtitle')) {
                        $table->text('contact_subtitle')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'faqs_data')) {
                        $table->json('faqs_data')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'social_links')) {
                        $table->json('social_links')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'otp_notice_image')) {
                        $table->string('otp_notice_image')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'otp_notice_text')) {
                        $table->text('otp_notice_text')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'footer_text')) {
                        $table->text('footer_text')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'blogs_data')) {
                        $table->json('blogs_data')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'custom_domain')) {
                        $table->string('custom_domain')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'custom_domain_status')) {
                        $table->tinyInteger('custom_domain_status')->default(0);
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'footer_quick_links')) {
                        $table->json('footer_quick_links')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'footer_legal_links')) {
                        $table->json('footer_legal_links')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'about_hero_image')) {
                        $table->string('about_hero_image')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'contact_image')) {
                        $table->string('contact_image')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'logo_type')) {
                        $table->string('logo_type')->default('image');
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'header_logo')) {
                        $table->string('header_logo')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'footer_logo')) {
                        $table->string('footer_logo')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'fare_calculator_data')) {
                        $table->json('fare_calculator_data')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'construction_data')) {
                        $table->json('construction_data')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'real_estate_data')) {
                        $table->json('real_estate_data')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'salon_spa_data')) {
                        $table->json('salon_spa_data')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'gym_fitness_data')) {
                        $table->json('gym_fitness_data')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'doctor_clinic_data')) {
                        $table->json('doctor_clinic_data')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'finance_data')) {
                        $table->json('finance_data')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'services_badge')) {
                        $table->string('services_badge')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'services_title')) {
                        $table->string('services_title')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'services_subtitle')) {
                        $table->text('services_subtitle')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'portfolio_badge')) {
                        $table->string('portfolio_badge')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'portfolio_title')) {
                        $table->string('portfolio_title')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'portfolio_subtitle')) {
                        $table->text('portfolio_subtitle')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'portfolio_hero_image')) {
                        $table->string('portfolio_hero_image')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'portfolio_primary_btn_text')) {
                        $table->string('portfolio_primary_btn_text')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'portfolio_primary_btn_url')) {
                        $table->string('portfolio_primary_btn_url')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'about_primary_btn_text')) {
                        $table->string('about_primary_btn_text')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'about_primary_btn_url')) {
                        $table->string('about_primary_btn_url')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'about_secondary_btn_text')) {
                        $table->string('about_secondary_btn_text')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'about_secondary_btn_url')) {
                        $table->string('about_secondary_btn_url')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'mission_title')) {
                        $table->string('mission_title')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'mission_text')) {
                        $table->text('mission_text')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'vision_title')) {
                        $table->string('vision_title')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'vision_text')) {
                        $table->text('vision_text')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'values_title')) {
                        $table->string('values_title')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'values_text')) {
                        $table->text('values_text')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'working_hours')) {
                        $table->text('working_hours')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'helpline_title')) {
                        $table->string('helpline_title')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'helpline_desc')) {
                        $table->text('helpline_desc')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'helpline_btn_text')) {
                        $table->string('helpline_btn_text')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'helpline_btn_url')) {
                        $table->string('helpline_btn_url')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'cta_banner_badge')) {
                        $table->string('cta_banner_badge')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'cta_banner_title')) {
                        $table->string('cta_banner_title')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'cta_banner_subtitle')) {
                        $table->text('cta_banner_subtitle')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'cta_banner_btn_text')) {
                        $table->string('cta_banner_btn_text')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'cta_banner_btn_url')) {
                        $table->string('cta_banner_btn_url')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'cta_banner_image')) {
                        $table->string('cta_banner_image')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'team_badge')) {
                        $table->string('team_badge')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'team_title')) {
                        $table->string('team_title')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'team_subtitle')) {
                        $table->text('team_subtitle')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'testimonials_badge')) {
                        $table->string('testimonials_badge')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'testimonials_title')) {
                        $table->string('testimonials_title')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'testimonials_subtitle')) {
                        $table->text('testimonials_subtitle')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'trust_bar_data')) {
                        $table->json('trust_bar_data')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'impact_features_data')) {
                        $table->json('impact_features_data')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'events_data')) {
                        $table->json('events_data')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'contact_bullets_data')) {
                        $table->json('contact_bullets_data')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'header_nav_links')) {
                        $table->json('header_nav_links')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'enable_call_btn')) {
                        $table->boolean('enable_call_btn')->default(true);
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'call_phone_number')) {
                        $table->string('call_phone_number')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'call_btn_position')) {
                        $table->string('call_btn_position')->default('left');
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'enable_whatsapp_btn')) {
                        $table->boolean('enable_whatsapp_btn')->default(true);
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'whatsapp_number')) {
                        $table->string('whatsapp_number')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'whatsapp_btn_position')) {
                        $table->string('whatsapp_btn_position')->default('right');
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'whatsapp_default_msg')) {
                        $table->text('whatsapp_default_msg')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'whatsapp_header_title')) {
                        $table->string('whatsapp_header_title')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'whatsapp_popup_message')) {
                        $table->text('whatsapp_popup_message')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'whatsapp_avatar_image')) {
                        $table->string('whatsapp_avatar_image')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'whatsapp_icon')) {
                        $table->string('whatsapp_icon')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'whatsapp_presets_data')) {
                        $table->json('whatsapp_presets_data')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'recaptcha_site_key')) {
                        $table->string('recaptcha_site_key')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'recaptcha_secret_key')) {
                        $table->string('recaptcha_secret_key')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'smtp_host')) {
                        $table->string('smtp_host')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'smtp_port')) {
                        $table->string('smtp_port')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'smtp_username')) {
                        $table->string('smtp_username')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'smtp_password')) {
                        $table->string('smtp_password')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'smtp_encryption')) {
                        $table->string('smtp_encryption')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'contact_receiver_email')) {
                        $table->string('contact_receiver_email')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'contact_receiver_subject')) {
                        $table->string('contact_receiver_subject')->nullable();
                    }
                });
            }
        } catch (\Throwable $e) {}

        // Add leftover columns one-by-one so a single failed ALTER cannot drop services/about/contact fields.
        $extraCols = [
            'services_badge' => 'string',
            'services_title' => 'string',
            'services_subtitle' => 'text',
            'about_primary_btn_text' => 'string',
            'about_primary_btn_url' => 'string',
            'about_secondary_btn_text' => 'string',
            'about_secondary_btn_url' => 'string',
            'mission_title' => 'string',
            'mission_text' => 'text',
            'vision_title' => 'string',
            'vision_text' => 'text',
            'values_title' => 'string',
            'values_text' => 'text',
            'helpline_title' => 'string',
            'helpline_desc' => 'text',
            'helpline_btn_text' => 'string',
            'helpline_btn_url' => 'string',
            'team_badge' => 'string',
            'team_title' => 'string',
            'team_subtitle' => 'text',
            'contact_bullets_data' => 'json',
            'portfolio_badge' => 'string',
            'portfolio_title' => 'string',
            'portfolio_subtitle' => 'text',
            'portfolio_hero_image' => 'string',
            'portfolio_primary_btn_text' => 'string',
            'portfolio_primary_btn_url' => 'string',
            'cta_banner_badge' => 'string',
            'cta_banner_title' => 'string',
            'cta_banner_subtitle' => 'text',
            'cta_banner_btn_text' => 'string',
            'cta_banner_btn_url' => 'string',
            'cta_banner_image' => 'string',
            'testimonials_badge' => 'string',
            'testimonials_title' => 'string',
            'testimonials_subtitle' => 'text',
            'working_hours' => 'text',
            'events_data' => 'json',
            'footer_quick_links' => 'json',
            'footer_legal_links' => 'json',
            'fare_calculator_data' => 'json',
            'google_map_api_key' => 'string',
            'google_maps_api_key' => 'string',
            'recaptcha_site_key' => 'string',
            'recaptcha_secret_key' => 'string',
            'smtp_host' => 'string',
            'smtp_port' => 'string',
            'smtp_username' => 'string',
            'smtp_password' => 'string',
            'smtp_encryption' => 'string',
            'contact_receiver_email' => 'string',
            'contact_receiver_subject' => 'string',
            'whatsapp_btn_position' => 'string',
            'whatsapp_default_msg' => 'text',
            'whatsapp_header_title' => 'string',
            'whatsapp_popup_message' => 'text',
            'whatsapp_avatar_image' => 'string',
            'whatsapp_icon' => 'string',
            'whatsapp_presets_data' => 'json',
            'impact_features_data' => 'json',
            'trust_bar_data' => 'json',
            'enable_call_btn' => 'string',
            'call_phone_number' => 'string',
            'call_btn_position' => 'string',
            'enable_whatsapp_btn' => 'string',
            'whatsapp_number' => 'string',
            'why_eyebrow' => 'string',
            'why_script_text' => 'string',
            'why_title' => 'string',
            'why_desc' => 'text',
            'why_image' => 'string',
            'why_bullets_data' => 'json',
            'event_highlight_badge' => 'string',
            'event_highlight_title' => 'string',
            'event_highlight_location' => 'string',
            'event_highlight_date' => 'string',
            'event_highlight_desc' => 'text',
            'event_highlight_btn_text' => 'string',
            'event_highlight_btn_url' => 'string',
            'event_highlight_image' => 'string',
            'event_highlight_attendees' => 'string',
        ];
        foreach ($extraCols as $col => $type) {
            try {
                if (!\Illuminate\Support\Facades\Schema::hasTable('wb_agency_settings')) {
                    break;
                }
                $existing = self::freshColumnListing();
                if (in_array($col, $existing, true)) {
                    continue;
                }
                \Illuminate\Support\Facades\Schema::table('wb_agency_settings', function (\Illuminate\Database\Schema\Blueprint $table) use ($col, $type) {
                    if ($type === 'text') {
                        $table->text($col)->nullable();
                    } elseif ($type === 'json') {
                        $table->json($col)->nullable();
                    } else {
                        $table->string($col)->nullable();
                    }
                });
            } catch (\Throwable $e) {
                try {
                    $sqlType = ($type === 'text' || $type === 'json') ? 'TEXT' : 'VARCHAR(255)';
                    \Illuminate\Support\Facades\DB::statement("ALTER TABLE `wb_agency_settings` ADD COLUMN `{$col}` {$sqlType} NULL");
                } catch (\Throwable $e2) {}
            }
        }
    }

    public static function freshColumnListing(): array
    {
        try {
            if (!\Illuminate\Support\Facades\Schema::hasTable('wb_agency_settings')) {
                return [];
            }
            $rows = \Illuminate\Support\Facades\DB::select('SHOW COLUMNS FROM `wb_agency_settings`');
            $cols = [];
            foreach ($rows as $row) {
                $field = is_array($row) ? ($row['Field'] ?? null) : ($row->Field ?? null);
                if (!empty($field)) {
                    $cols[] = $field;
                }
            }
            if (!empty($cols)) {
                return $cols;
            }
        } catch (\Throwable $e) {}
        try {
            return \Illuminate\Support\Facades\Schema::getColumnListing('wb_agency_settings');
        } catch (\Throwable $e) {
            return [];
        }
    }

    public function isFeatureEnabled(string $featureName, $customer = null): bool
    {
        // 1. If customer passed or bound to this setting, check real customer package
        if (!$customer && $this->customer_id) {
            $customer = \App\Models\WebsiteBuilder\WbCustomer::find($this->customer_id);
        }

        if ($customer && !empty($customer->id)) {
            $packageId = $customer->package_id;
            if (!$packageId && \Illuminate\Support\Facades\Schema::hasTable('wb_template_purchases')) {
                $purch = \App\Models\WebsiteBuilder\WbTemplatePurchase::where(function($q) use ($customer) {
                    if (!empty($customer->id)) $q->where('customer_id', $customer->id);
                    if (!empty($customer->email)) $q->orWhere('customer_email', $customer->email);
                })->latest()->first();
                if ($purch && !empty($purch->package_id)) {
                    $packageId = $purch->package_id;
                }
            }

            if ($packageId) {
                $package = \App\Models\WebsiteBuilder\WbPackage::find($packageId);
                if ($package) {
                    return $this->evaluatePackageFeature($package, $featureName);
                }
            }
        }

        // 2. Demo themes & preview: resolve package dynamically from request/session or active package
        $pkgParam = request('package_id')
            ?? request('package')
            ?? request('plan')
            ?? request('package_slug')
            ?? session('demo_package_id')
            ?? session('demo_package')
            ?? session('selected_package')
            ?? session('selected_plan');

        $demoPkg = null;
        if ($pkgParam && \Illuminate\Support\Facades\Schema::hasTable('wb_packages')) {
            if (is_numeric($pkgParam)) {
                $demoPkg = \App\Models\WebsiteBuilder\WbPackage::find($pkgParam);
            }
            if (!$demoPkg && is_string($pkgParam)) {
                $cleanPkg = strtolower(trim($pkgParam));
                $demoPkg = \App\Models\WebsiteBuilder\WbPackage::where('slug', $cleanPkg)
                    ->orWhereRaw('LOWER(name) = ?', [$cleanPkg])
                    ->first();
            }
        }

        // If no explicit package requested for demo, check popular or first active package
        if (!$demoPkg && \Illuminate\Support\Facades\Schema::hasTable('wb_packages')) {
            $demoPkg = \App\Models\WebsiteBuilder\WbPackage::where('is_popular', true)->where('is_active', true)->first()
                ?? \App\Models\WebsiteBuilder\WbPackage::where('is_active', true)->first();
        }

        if ($demoPkg) {
            return $this->evaluatePackageFeature($demoPkg, $featureName);
        }

        return true;
    }

    private function evaluatePackageFeature($package, string $featureName): bool
    {
        switch ($featureName) {
            case 'contact_form':
                return (bool) ($package->contact_form_allowed ?? true);
            case 'map_section':
                return (bool) ($package->map_section_allowed ?? true);
            case 'custom_domain':
                return (bool) ($package->custom_domain_allowed ?? true);
            case 'call_whatsapp':
                return (bool) ($package->call_whatsapp_allowed ?? true);
            case 'blog':
                return (bool) ($package->blog_allowed ?? true);
            case 'white_label':
                return (bool) ($package->white_label_allowed ?? true);
            case 'ai_tools':
                return (bool) ($package->ai_tools_allowed ?? true);
            default:
                return true;
        }
    }

    public static function normalizeTemplateSlug(?string $slug): string
    {
        if (empty($slug)) {
            return 'digital_agency';
        }
        $s = strtolower(trim((string)$slug));
        if (in_array($s, ['interior', 'interiorcraft', 'interior_template', 'interior_agency'], true) || str_contains($s, 'interior')) {
            return 'interior';
        }
        if (in_array($s, ['texigo', 'taxigo', 'taxigo mobility', 'texigo_agency', 'texigo_theme', 'taxi', 'tex'], true) || str_contains($s, 'taxi') || str_contains($s, 'texigo')) {
            return 'texigo';
        }
        if (in_array($s, ['construction', 'buildcraft', 'construction_agency', 'construction_theme', 'build'], true) || str_contains($s, 'construct') || str_contains($s, 'buildcraft')) {
            return 'construction';
        }
        if (in_array($s, ['evently', 'evently_theme', 'event', 'events'], true) || str_contains($s, 'evently')) {
            return 'evently';
        }
        if (in_array($s, ['real_estate', 'realestate', 'real-estate', 'elitenest', 'real_estate_theme', 'real_estate_agency'], true) || str_contains($s, 'real_estate') || str_contains($s, 'realestate') || str_contains($s, 'elitenest')) {
            return 'real_estate';
        }
        if (in_array($s, ['salon_spa', 'salon-spa', 'salonspa', 'salon', 'spa', 'glowstudio', 'salon_spa_theme'], true) || str_contains($s, 'salon') || str_contains($s, 'glowstudio')) {
            return 'salon_spa';
        }
        if (in_array($s, ['gym_fitness', 'gym-fitness', 'gymfitness', 'gym', 'fitness', 'fitzone', 'gym_fitness_theme'], true) || str_contains($s, 'gym') || str_contains($s, 'fitzone') || str_contains($s, 'fitness')) {
            return 'gym_fitness';
        }
        if (in_array($s, ['doctor_clinic', 'doctor-clinic', 'doctorclinic', 'doctor', 'clinic', 'medical', 'healthcare', 'careplus', 'doctor_clinic_theme'], true) || str_contains($s, 'doctor') || str_contains($s, 'clinic') || str_contains($s, 'careplus') || str_contains($s, 'medical')) {
            return 'doctor_clinic';
        }
        if (in_array($s, ['finance', 'financia', 'finance_theme', 'financial', 'loan', 'loans'], true) || str_contains($s, 'financ')) {
            return 'finance';
        }
        return 'digital_agency';
    }

    public static function getTemplateTypeVariants(string $type): array
    {
        $type = self::normalizeTemplateSlug($type);
        $map = [
            'interior' => ['interior', 'interiorcraft', 'InteriorCRAFT', 'interior_template', 'interior_agency', 'interior design'],
            'texigo' => ['texigo', 'taxigo', 'TaxiGo Mobility', 'taxigo mobility', 'texigo_agency', 'texigo_theme', 'taxi', 'tex'],
            'construction' => ['construction', 'buildcraft', 'BuildCraft Construction', 'buildcraft construction', 'construction_agency', 'construction_theme', 'build'],
            'evently' => ['evently', 'Evently', 'evently_theme', 'event', 'events'],
            'real_estate' => ['real_estate', 'realestate', 'real-estate', 'EliteNest Real Estate', 'elitenest', 'real_estate_theme', 'real_estate_agency'],
            'salon_spa' => ['salon_spa', 'salon-spa', 'salonspa', 'GlowStudio Salon & Spa', 'glowstudio', 'salon_spa_theme', 'salon', 'spa'],
            'gym_fitness' => ['gym_fitness', 'gym-fitness', 'gymfitness', 'FitZone Gym & Fitness', 'fitzone', 'gym_fitness_theme', 'gym', 'fitness'],
            'doctor_clinic' => ['doctor_clinic', 'doctor-clinic', 'doctorclinic', 'CarePlus Medical & Healthcare', 'careplus', 'doctor_clinic_theme', 'doctor', 'clinic', 'medical', 'healthcare'],
            'finance' => ['finance', 'financia', 'Financia Finance & Loans', 'finance_theme', 'financial', 'loan', 'loans'],
            'digital_agency' => ['digital_agency', 'Digital Agency', 'digital agency', 'agency', 'design_agency', 'agency_template'],
        ];
        return $map[$type] ?? [$type];
    }

    public static function isDigitalAgencyPlaceholder(string $key, $value): bool
    {
        if (is_null($value) || $value === '' || (is_array($value) && count($value) === 0)) {
            return true;
        }

        switch ($key) {
            case 'hero_title':
                $v = strtolower(trim((string)$value));
                return $v === 'increase your customers loyalty'
                    || str_contains($v, 'increase your customers')
                    || str_contains($v, 'customers loyalty');

            case 'hero_badge':
                $v = strtolower(trim((string)$value));
                return in_array($v, ['creative digital solutions', 'digital agency', 'designagency'], true);

            case 'hero_subtitle':
                $v = strtolower(trim((string)$value));
                return str_contains($v, 'earn more customers, stand out from competitors')
                    || str_contains($v, 'help businesses like yours earn more customers');

            case 'hero_image':
                $v = trim((string)$value);
                if (str_starts_with($v, 'uploads/')) {
                    return false; // User-uploaded image is genuine and preserved!
                }
                return empty($v)
                    || $v === 'assets/website_builder/agency_hero_woman.png'
                    || str_contains($v, 'Digital_agency')
                    || str_contains($v, 'agency_hero_woman');

            case 'primary_btn_text':
                return trim((string)$value) === 'Get Started';

            case 'secondary_btn_text':
                return trim((string)$value) === 'View Our Work';

            case 'services_badge':
                return in_array(trim((string)$value), ['WHAT WE DO', 'OUR SERVICES', 'Our Services'], true);

            case 'services_title':
                $v = strtolower(trim((string)$value));
                return $v === 'high-impact services to help your business grow'
                    || $v === 'our services';

            case 'services_subtitle':
                $v = strtolower(trim((string)$value));
                return str_contains($v, 'end-to-end digital solutions')
                    || str_contains($v, 'transform your business');

            case 'services_data':
                $arr = self::safeJsonDecodeArray($value);
                if (empty($arr)) return true;
                $titles = array_map(function($item) {
                    return strtolower(trim($item['title'] ?? ''));
                }, $arr);
                return in_array('web design', $titles, true)
                    || in_array('website design', $titles, true)
                    || in_array('web development', $titles, true)
                    || in_array('seo optimization', $titles, true)
                    || in_array('digital marketing', $titles, true)
                    || in_array('digital branding', $titles, true);

            case 'portfolio_badge':
                return in_array(trim((string)$value), ['OUR WORK', 'OUR PORTFOLIO', 'Our Portfolio', 'Our Work'], true);

            case 'portfolio_title':
                $v = strtolower(trim((string)$value));
                return $v === 'recent work that delivers real results'
                    || str_contains($v, 'our work speaks');

            case 'portfolio_subtitle':
                $v = strtolower(trim((string)$value));
                return str_contains($v, 'digital agency projects')
                    || str_contains($v, 'innovative websites, apps');

            case 'portfolio_data':
                $arr = self::safeJsonDecodeArray($value);
                if (empty($arr)) return true;
                $titles = array_map(function($item) {
                    return strtolower(trim($item['title'] ?? ''));
                }, $arr);
                return in_array('fintech website redesign', $titles, true)
                    || in_array('e-commerce website', $titles, true)
                    || in_array('e-commerce platform', $titles, true)
                    || in_array('mobile banking app', $titles, true)
                    || in_array('brand identity design', $titles, true)
                    || in_array('saas dashboard design', $titles, true);

            case 'stats_data':
                if ($value === null || $value === '') return true;
                $arr = self::safeJsonDecodeArray($value);
                if (empty($arr)) return false;
                $labels = array_map(function($item) {
                    return strtolower(trim($item['label'] ?? ''));
                }, $arr);
                $numbers = array_map(function($item) {
                    return strtolower(trim($item['number'] ?? ($item['num'] ?? '')));
                }, $arr);
                return in_array('projects completed', $labels, true)
                    && in_array('support available', $labels, true)
                    && in_array('8+', $numbers, true);

            case 'testimonials_data':
                $arr = self::safeJsonDecodeArray($value);
                if (empty($arr)) return true;
                $names = array_map(function($item) {
                    return strtolower(trim($item['name'] ?? ''));
                }, $arr);
                return in_array('john smith', $names, true)
                    || in_array('sarah johnson', $names, true);

            case 'about_hero_title':
                $v = strtolower(trim((string)$value));
                return $v === 'we build digital experiences that drive growth';

            case 'about_hero_subtitle':
                $v = strtolower(trim((string)$value));
                return str_contains($v, 'transforming businesses through modern digital solutions');

            case 'story_title':
                $v = strtolower(trim((string)$value));
                return $v === 'crafting digital excellence since 2016';

            case 'story_text':
                $v = strtolower(trim((string)$value));
                return str_contains($v, 'navigate the digital landscape')
                    || str_contains($v, 'boutique studio into a full-service digital agency');

            case 'cta_banner_title':
                $v = strtolower(trim((string)$value));
                return $v === 'ready to grow your business online?'
                    || $v === 'ready to grow your business?';

            case 'cta_banner_subtitle':
                $v = strtolower(trim((string)$value));
                return str_contains($v, 'build something extraordinary together')
                    || str_contains($v, 'create something amazing for your brand');

            case 'footer_text':
                $v = strtolower(trim((string)$value));
                return str_contains($v, 'creative digital agency helping businesses grow');

            case 'blogs_data':
                $arr = self::safeJsonDecodeArray($value);
                if (empty($arr)) return true;
                $titles = array_map(function($item) {
                    return strtolower(trim($item['title'] ?? ''));
                }, $arr);
                return in_array('10 modern ui/ux trends shaping digital products in 2026', $titles, true)
                    || in_array('how strategic branding drives revenue growth for startups', $titles, true)
                    || in_array('maximizing search visibility with data-driven seo tactics', $titles, true)
                    || in_array('10 modern ui/ux trends', $titles, true);

            default:
                return false;
        }
    }

    public static function isDefaultBlogPlaceholderForOtherTheme(string $targetTheme, $value): bool
    {
        $arr = self::safeJsonDecodeArray($value);
        if (empty($arr)) {
            return true;
        }
        $titles = array_map(function($item) {
            return strtolower(trim($item['title'] ?? ''));
        }, $arr);

        $defaultTitlesByTheme = [
            'digital_agency' => [
                '10 modern ui/ux trends shaping digital products in 2026',
                'how strategic branding drives revenue growth for startups',
                'maximizing search visibility with data-driven seo tactics',
                '10 modern ui/ux trends',
            ],
            'interior' => [
                '10 architectural & interior design trends for 2026',
                'how space planning enhances ergonomic office environments',
                'maximizing natural light & mood lighting in living spaces',
                '10 simple ways to make your home look expensive',
                'top interior design trends for 2025',
                'how to maximize small spaces with smart design',
            ],
            'texigo' => [
                '5 essential safety tips for night cab rides',
                'how to book airport transfers stress-free',
                'why electric vehicles are the future of urban fleet',
            ],
            'construction' => [
                'modern sustainable building materials for 2026',
                'key steps in commercial building project management',
                'safety protocols every site supervisor must follow',
            ],
            'evently' => [
                '10 wedding planning secrets for an unforgettable day',
                'how to host impactful corporate summits & galas',
                'trending event decor & lighting styles in 2026',
                '10 must-know tips for planning a flawless wedding',
                'how to make your corporate conference unforgettable',
                'top event decoration trends for 2025',
            ],
        ];

        foreach ($defaultTitlesByTheme as $theme => $themeTitles) {
            if ($theme !== $targetTheme) {
                foreach ($themeTitles as $dt) {
                    if (in_array($dt, $titles, true)) {
                        return true;
                    }
                }
            }
        }

        return false;
    }

    public function healThemeDefaults(?string $themeSlug = null): bool
    {
        $theme = self::normalizeTemplateSlug($themeSlug ?: $this->template_type);
        if (empty($theme)) {
            return false;
        }

        $dummy = self::resolveDummyInstance($theme, $this->customer_id);
        $dirty = false;

        if ($theme === 'digital_agency') {
            if (self::isDefaultBlogPlaceholderForOtherTheme('digital_agency', $this->blogs_data)) {
                $this->blogs_data = $dummy->blogs_data;
                $dirty = true;
            }
            if ($dirty) {
                try {
                    $this->save();
                } catch (\Throwable $e) {}
            }
            return $dirty;
        }

        $checkFields = [
            'hero_badge',
            'hero_title',
            'hero_subtitle',
            'primary_btn_text',
            'primary_btn_url',
            'secondary_btn_text',
            'secondary_btn_url',
            'services_badge',
            'services_title',
            'services_subtitle',
            'services_data',
            'portfolio_badge',
            'portfolio_title',
            'portfolio_subtitle',
            'portfolio_data',
            'portfolio_hero_image',
            'stats_data',
            'testimonials_data',
            'about_hero_title',
            'about_hero_subtitle',
            'about_hero_image',
            'contact_image',
            'story_title',
            'story_text',
            'cta_banner_badge',
            'cta_banner_title',
            'cta_banner_subtitle',
            'cta_banner_btn_text',
            'cta_banner_btn_url',
            'footer_text',
            'blogs_data',
        ];

        foreach ($checkFields as $field) {
            $current = $this->$field;
            if (self::isDigitalAgencyPlaceholder($field, $current)) {
                $this->$field = $dummy->$field;
                $dirty = true;
            }
        }

        if (self::isDefaultBlogPlaceholderForOtherTheme($theme, $this->blogs_data)) {
            $this->blogs_data = $dummy->blogs_data;
            $dirty = true;
        }

        // Safely expand uncustomized default slider arrays (services, testimonials, blogs) to include extra demo items
        if (is_array($this->services_data) && is_array($dummy->services_data) && count($this->services_data) <= 6 && count($dummy->services_data) > count($this->services_data)) {
            $firstTitle = $this->services_data[0]['title'] ?? null;
            if ($firstTitle && $firstTitle === ($dummy->services_data[0]['title'] ?? null)) {
                $this->services_data = $dummy->services_data;
                $dirty = true;
            }
        }
        if (is_array($this->testimonials_data) && is_array($dummy->testimonials_data) && count($this->testimonials_data) <= 3 && count($dummy->testimonials_data) > count($this->testimonials_data)) {
            $firstName = $this->testimonials_data[0]['name'] ?? null;
            if ($firstName && $firstName === ($dummy->testimonials_data[0]['name'] ?? null)) {
                $this->testimonials_data = $dummy->testimonials_data;
                $dirty = true;
            }
        }
        if (is_array($this->blogs_data) && is_array($dummy->blogs_data) && count($this->blogs_data) <= 3 && count($dummy->blogs_data) > count($this->blogs_data)) {
            $firstBlog = $this->blogs_data[0]['title'] ?? null;
            if ($firstBlog && $firstBlog === ($dummy->blogs_data[0]['title'] ?? null)) {
                $this->blogs_data = $dummy->blogs_data;
                $dirty = true;
            }
        }
        if (is_array($this->portfolio_data) && is_array($dummy->portfolio_data) && count($this->portfolio_data) <= 5 && count($dummy->portfolio_data) > count($this->portfolio_data)) {
            $firstPort = $this->portfolio_data[0]['title'] ?? null;
            if ($firstPort && $firstPort === ($dummy->portfolio_data[0]['title'] ?? null)) {
                $this->portfolio_data = $dummy->portfolio_data;
                $dirty = true;
            }
        }

        // Hero image: only heal if empty or default digital agency asset, never touch user uploads!
        if (self::isDigitalAgencyPlaceholder('hero_image', $this->hero_image)) {
            $this->hero_image = $dummy->hero_image;
            $dirty = true;
        }

        // Header and footer logos: only replace if empty or default digital agency logo
        if (empty($this->header_logo) || str_contains((string)$this->header_logo, 'Digital_agency') || str_contains((string)$this->header_logo, 'agency_logo')) {
            if (!empty($dummy->header_logo)) {
                $this->header_logo = $dummy->header_logo;
                $dirty = true;
            }
        }
        if (empty($this->footer_logo) || str_contains((string)$this->footer_logo, 'Digital_agency') || str_contains((string)$this->footer_logo, 'agency_logo')) {
            if (!empty($dummy->footer_logo)) {
                $this->footer_logo = $dummy->footer_logo;
                $dirty = true;
            }
        }

        // Theme specific sections
        if ($theme === 'texigo') {
            if (empty($this->fare_calculator_data)) {
                $this->fare_calculator_data = $dummy->fare_calculator_data;
                $dirty = true;
            } elseif (is_array($this->fare_calculator_data['vehicles'] ?? null) && count($this->fare_calculator_data['vehicles']) <= 4 && ($this->fare_calculator_data['vehicles'][0]['name'] ?? '') === ($dummy->fare_calculator_data['vehicles'][0]['name'] ?? '')) {
                $fc = $this->fare_calculator_data;
                $fc['vehicles'] = $dummy->fare_calculator_data['vehicles'];
                $this->fare_calculator_data = $fc;
                $dirty = true;
            }
        }
        if ($theme === 'construction' && empty($this->construction_data)) {
            $this->construction_data = $dummy->construction_data;
            $dirty = true;
        }
        if ($theme === 'real_estate') {
            if (empty($this->hero_image) || $this->hero_image === 'assets/website_builder/Templates/Real_estate/hero_villa.jpg') {
                $this->hero_image = 'assets/website_builder/Templates/Real_estate/herobanner_realestate.webp';
                $dirty = true;
            }
            if (empty($this->real_estate_data)) {
                $this->real_estate_data = $dummy->real_estate_data;
                $dirty = true;
            } else {
                $reData = $this->real_estate_data;
                $reChanged = false;
                if (!empty($reData['lands']) && is_array($reData['lands']) && isset($reData['lands'][2]['image']) && $reData['lands'][2]['image'] === 'assets/website_builder/Templates/Real_estate/land_plot_1.jpg' && ($reData['lands'][2]['title'] ?? '') === 'Lakeside Villa Plot') {
                    foreach ($reData['lands'] as $idx => &$landItem) {
                        if (isset($dummy->real_estate_data['lands'][$idx]) && ($landItem['title'] ?? '') === ($dummy->real_estate_data['lands'][$idx]['title'] ?? '')) {
                            $landItem['image'] = $dummy->real_estate_data['lands'][$idx]['image'];
                            $landItem['gallery'] = $dummy->real_estate_data['lands'][$idx]['gallery'];
                            $reChanged = true;
                        }
                    }
                    unset($landItem);
                }
                if (!empty($reData['properties']) && is_array($reData['properties']) && isset($reData['properties'][0]['gallery']) && count((array)$reData['properties'][0]['gallery']) < 6) {
                    foreach ($reData['properties'] as $idx => &$propItem) {
                        if (isset($dummy->real_estate_data['properties'][$idx]) && ($propItem['title'] ?? '') === ($dummy->real_estate_data['properties'][$idx]['title'] ?? '')) {
                            $propItem['gallery'] = $dummy->real_estate_data['properties'][$idx]['gallery'];
                            $reChanged = true;
                        }
                    }
                    unset($propItem);
                }
                if ($reChanged) {
                    $this->real_estate_data = $reData;
                    $dirty = true;
                }
            }
            if (empty($this->why_bullets_data) || $this->why_bullets_data === 'null' || $this->why_bullets_data === '[]') {
                $this->why_bullets_data = $dummy->why_bullets_data;
                $dirty = true;
            }
            if (empty($this->why_title)) {
                $this->why_title = $dummy->why_title;
                $this->why_desc = $dummy->why_desc;
                $dirty = true;
            }
        }
        if ($theme === 'salon_spa') {
            if (empty($this->hero_image) || $this->hero_image === 'assets/website_builder/Templates/Salon_spa/hero_bride.jpg') {
                $this->hero_image = 'assets/website_builder/Templates/Salon_spa/Elegant Bridal Portrait with Plum Bokeh Space.png';
                $dirty = true;
            }
            if (empty($this->salon_spa_data)) {
                $this->salon_spa_data = $dummy->salon_spa_data;
                $dirty = true;
            }
        }
        if ($theme === 'gym_fitness') {
            if (empty($this->hero_image) || $this->hero_image === 'assets/website_builder/Templates/Gym_fitness/hero_fitness.jpg') {
                $this->hero_image = 'assets/website_builder/Templates/Gym_fitness/Dynamic Fitness Training Banner.png';
                $dirty = true;
            }
            if (empty($this->gym_fitness_data)) {
                $this->gym_fitness_data = $dummy->gym_fitness_data;
                $dirty = true;
            } else {
                $gfData = $this->gym_fitness_data;
                $gfChanged = false;
                if (is_array($gfData['classes'] ?? null) && count($gfData['classes']) <= 5 && ($gfData['classes'][0]['title'] ?? '') === ($dummy->gym_fitness_data['classes'][0]['title'] ?? '')) {
                    $gfData['classes'] = $dummy->gym_fitness_data['classes'];
                    $gfChanged = true;
                }
                if (is_array($gfData['plans'] ?? null) && count($gfData['plans']) <= 3 && ($gfData['plans'][0]['name'] ?? '') === ($dummy->gym_fitness_data['plans'][0]['name'] ?? '')) {
                    $gfData['plans'] = $dummy->gym_fitness_data['plans'];
                    $gfChanged = true;
                }
                if ($gfChanged) {
                    $this->gym_fitness_data = $gfData;
                    $dirty = true;
                }
            }
            if (is_array($this->team_members_data) && count($this->team_members_data) <= 5 && ($this->team_members_data[0]['name'] ?? '') === ($dummy->team_members_data[0]['name'] ?? '')) {
                $this->team_members_data = $dummy->team_members_data;
                $dirty = true;
            } else {
                $gfArr = self::safeJsonDecodeArray($this->gym_fitness_data);
                $gfChanged = false;
                if (!empty($gfArr['hero_slides'][0]['image']) && $gfArr['hero_slides'][0]['image'] === 'assets/website_builder/Templates/Gym_fitness/hero_fitness.jpg') {
                    $gfArr['hero_slides'] = $dummy->gym_fitness_data['hero_slides'];
                    $gfChanged = true;
                }
                if (empty($gfArr['about_image']) || str_contains((string)$gfArr['about_image'], 'unsplash.com/photo-1581009146145')) {
                    $gfArr['about_image'] = $dummy->gym_fitness_data['about_image'];
                    $gfChanged = true;
                }
                if (empty($gfArr['testimonial_banner_image']) || str_contains((string)$gfArr['testimonial_banner_image'], 'unsplash.com/photo-1594381898411')) {
                    $gfArr['testimonial_banner_image'] = $dummy->gym_fitness_data['testimonial_banner_image'];
                    $gfChanged = true;
                }
                if (!empty($gfArr['plans'][0]['monthly_price']) && $gfArr['plans'][0]['monthly_price'] === '$29') {
                    $gfArr['plans'] = $dummy->gym_fitness_data['plans'];
                    $gfChanged = true;
                }
                if ($gfChanged) {
                    $this->gym_fitness_data = $gfArr;
                    $dirty = true;
                }
            }
        }
        if ($theme === 'doctor_clinic') {
            if (empty($this->hero_image) || $this->hero_image === 'assets/website_builder/Templates/Doctor_clinic/hero_doctors.jpg') {
                $this->hero_image = 'assets/website_builder/Templates/Doctor_clinic/hero_banner.webp';
                $dirty = true;
            }
            if (empty($this->doctor_clinic_data)) {
                $this->doctor_clinic_data = $dummy->doctor_clinic_data;
                $dirty = true;
            } else {
                $dcArr = self::safeJsonDecodeArray($this->doctor_clinic_data);
                $dcChanged = false;
                if (!empty($dcArr['hero_slides'][0]['image']) && $dcArr['hero_slides'][0]['image'] === 'assets/website_builder/Templates/Doctor_clinic/hero_doctors.jpg') {
                    $dcArr['hero_slides'] = $dummy->doctor_clinic_data['hero_slides'];
                    $dcChanged = true;
                }
                if (empty($dcArr['about_image']) || $dcArr['about_image'] === 'assets/website_builder/Templates/Doctor_clinic/about_clinic.jpg') {
                    $dcArr['about_image'] = $dummy->doctor_clinic_data['about_image'];
                    $dcChanged = true;
                }
                if ($dcChanged) {
                    $this->doctor_clinic_data = $dcArr;
                    $dirty = true;
                }
            }
        }
        if ($theme === 'finance') {
            $siteLow = strtolower((string) ($this->site_title ?? ''));
            $heroTitleLow = strtolower((string) ($this->hero_title ?? ''));
            $heroImgLow = strtolower((string) ($this->hero_image ?? ''));
            $isWrongThemeData = str_contains($siteLow, 'elitenest') || str_contains($siteLow, 'careplus') || str_contains($siteLow, 'fitzone') || str_contains($siteLow, 'glowstudio')
                || str_contains($heroTitleLow, 'health') || str_contains($heroTitleLow, 'property') || str_contains($heroTitleLow, 'fitness') || str_contains($heroTitleLow, 'salon')
                || str_contains($heroImgLow, 'doctor_clinic') || str_contains($heroImgLow, 'real_estate') || str_contains($heroImgLow, 'gym_fitness') || str_contains($heroImgLow, 'salon_spa');

            if ($isWrongThemeData || empty($this->site_title)) {
                $this->site_title = $dummy->site_title;
                $this->email = $dummy->email;
                $this->phone = $dummy->phone;
                $this->address = $dummy->address;
                $this->footer_about = $dummy->footer_about;
                $this->copyright_text = $dummy->copyright_text;
                $this->hero_title = $dummy->hero_title;
                $this->hero_subtitle = $dummy->hero_subtitle;
                $this->hero_image = $dummy->hero_image;
                $this->about_badge = $dummy->about_badge;
                $this->about_title = $dummy->about_title;
                $this->about_desc_1 = $dummy->about_desc_1;
                $this->about_image = $dummy->about_image;
                $this->services_badge = $dummy->services_badge;
                $this->services_title = $dummy->services_title;
                $this->stats_data = $dummy->stats_data;
                $this->testimonials_data = $dummy->testimonials_data;
                $this->blogs_data = $dummy->blogs_data;
                $this->finance_data = $dummy->finance_data;
                $dirty = true;
            } elseif (empty($this->finance_data)) {
                $this->finance_data = $dummy->finance_data;
                $dirty = true;
            } else {
                $fdArr = self::safeJsonDecodeArray($this->finance_data);
                $fdChanged = false;
                if (empty($fdArr['hero_slides'])) {
                    $fdArr['hero_slides'] = $dummy->finance_data['hero_slides'];
                    $fdChanged = true;
                }
                if (empty($fdArr['emi_bg_image'])) {
                    $fdArr['emi_bg_image'] = $dummy->finance_data['emi_bg_image'];
                    $fdChanged = true;
                }
                if (empty($fdArr['offer_bg_image'])) {
                    $fdArr['offer_bg_image'] = $dummy->finance_data['offer_bg_image'];
                    $fdChanged = true;
                }
                // Ensure FontAwesome Free 6 icons (replace Pro-only icons)
                if (!empty($this->stats_data) && is_array($this->stats_data)) {
                    $sArr = $this->stats_data;
                    $sChanged = false;
                    foreach ($sArr as $si => $sv) {
                        if (($sv['icon'] ?? '') === 'fa-shield-check') {
                            $sArr[$si]['icon'] = 'fa-shield-halved';
                            $sChanged = true;
                        }
                    }
                    if ($sChanged) { $this->stats_data = $sArr; $dirty = true; }
                }
                if (!empty($fdArr['why_choose_card_items']) && is_array($fdArr['why_choose_card_items'])) {
                    foreach ($fdArr['why_choose_card_items'] as $wi => $wv) {
                        if (($wv['icon'] ?? '') === 'fa-file-check') {
                            $fdArr['why_choose_card_items'][$wi]['icon'] = 'fa-file-shield';
                            $fdChanged = true;
                        }
                    }
                }
                if ($fdChanged) {
                    $this->finance_data = $fdArr;
                    $dirty = true;
                }
            }
        }
        if ($theme === 'evently') {
            if (empty($this->why_bullets_data) || $this->why_bullets_data === 'null' || $this->why_bullets_data === '[]') {
                $this->why_bullets_data = $dummy->why_bullets_data;
                $dirty = true;
            }
            if (empty($this->why_title)) {
                $this->why_title = $dummy->why_title;
                $this->why_desc = $dummy->why_desc;
                $this->why_image = $dummy->why_image;
                $this->why_eyebrow = $dummy->why_eyebrow;
                $this->why_script_text = $dummy->why_script_text;
                $dirty = true;
            }
            if (empty($this->event_highlight_title)) {
                $this->event_highlight_badge = $dummy->event_highlight_badge;
                $this->event_highlight_title = $dummy->event_highlight_title;
                $this->event_highlight_location = $dummy->event_highlight_location;
                $this->event_highlight_date = $dummy->event_highlight_date;
                $this->event_highlight_desc = $dummy->event_highlight_desc;
                $this->event_highlight_btn_text = $dummy->event_highlight_btn_text;
                $this->event_highlight_btn_url = $dummy->event_highlight_btn_url;
                $this->event_highlight_image = $dummy->event_highlight_image;
                $this->event_highlight_attendees = $dummy->event_highlight_attendees;
                $dirty = true;
            }
        }

        self::applyEditableSectionDefaults($this, $theme, false);

        if ($dirty) {
            try {
                $this->save();
            } catch (\Throwable $e) {}
        }

        return $dirty;
    }

    public static function getDemoDefaults($templateType = 'digital_agency'): self
    {
        self::ensureColumnsExist();
        $templateType = self::normalizeTemplateSlug($templateType);

        $fresh = self::resolveDummyInstance($templateType, null);

        $setting = null;
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('wb_agency_settings')) {
                $possibleSlugs = self::getTemplateTypeVariants($templateType);
                $setting = self::where(function($q) {
                    $q->whereNull('customer_id')->orWhere('customer_id', 0);
                })->whereIn('template_type', $possibleSlugs)->first();
            }
        } catch (\Throwable $e) {}

        if (!$setting) {
            $setting = $fresh;
            $setting->template_type = $templateType;
            try {
                $setting->save();
            } catch (\Throwable $e) {}
        } else {
            // Standardize template_type if it was stored with a legacy label
            if ($setting->template_type !== $templateType) {
                $setting->template_type = $templateType;
                try {
                    $setting->save();
                } catch (\Throwable $e) {}
            }
            if ($templateType !== 'digital_agency') {
                $setting->healThemeDefaults($templateType);
            } else {
                // Self-heal if digital_agency demo row was ever overwritten with another theme's hero/services
                $heroImgLow = strtolower((string) ($setting->hero_image ?? ''));
                $heroTitleLow = strtolower((string) ($setting->hero_title ?? ''));
                if (str_contains($heroImgLow, 'real_estate') || str_contains($heroImgLow, 'herobanner_realestate') || str_contains($heroTitleLow, 'perfect property')) {
                    $setting->site_title = $fresh->site_title;
                    $setting->hero_badge = $fresh->hero_badge;
                    $setting->hero_title = $fresh->hero_title;
                    $setting->hero_subtitle = $fresh->hero_subtitle;
                    $setting->hero_image = $fresh->hero_image;
                    $setting->primary_btn_text = $fresh->primary_btn_text;
                    $setting->primary_btn_url = $fresh->primary_btn_url;
                    $setting->secondary_btn_text = $fresh->secondary_btn_text;
                    $setting->secondary_btn_url = $fresh->secondary_btn_url;
                    $setting->stats_data = $fresh->stats_data;
                    $setting->services_badge = $fresh->services_badge;
                    $setting->services_title = $fresh->services_title;
                    $setting->services_subtitle = $fresh->services_subtitle;
                    $setting->services_data = $fresh->services_data;
                    $setting->testimonials_data = $fresh->testimonials_data;
                    try { $setting->save(); } catch (\Throwable $e) {}
                }
            }
        }
        return $setting;
    }

    public static function getDefaults($customerId = null): self
    {
        self::ensureColumnsExist();
        if (!$customerId) {
            return self::getDemoDefaults('digital_agency');
        }

        $setting = null;
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('wb_agency_settings')) {
                $setting = self::where('customer_id', $customerId)->first();

                // If setting exists, verify and synchronize specific theme (never let digital_agency overwrite a real theme)
                if ($setting && \Illuminate\Support\Facades\Schema::hasTable('wb_customers')) {
                    $cust = WbCustomer::find($customerId);
                    if ($cust) {
                        $purchase = null;
                        if (!empty($cust->email) && \Illuminate\Support\Facades\Schema::hasTable('wb_template_purchases')) {
                            $purchase = WbTemplatePurchase::where(function($q) use ($cust) {
                                if (!empty($cust->id)) $q->where('customer_id', $cust->id);
                                if (!empty($cust->email)) $q->orWhere('customer_email', $cust->email)->orWhereRaw('LOWER(customer_email) = ?', [strtolower($cust->email)]);
                            })->latest()->first();
                        }

                        $authoritativeTheme = null;
                        if ($purchase && !empty($purchase->template_slug) && $purchase->template_slug !== 'digital_agency') {
                            $authoritativeTheme = $purchase->template_slug;
                        } elseif (!empty($setting->template_type) && $setting->template_type !== 'digital_agency') {
                            $authoritativeTheme = $setting->template_type;
                        } elseif (!empty($cust->subdomain)) {
                            $subLow = strtolower(trim($cust->subdomain));
                            if (str_contains($subLow, 'evently') || str_contains($subLow, 'event')) {
                                $authoritativeTheme = 'evently';
                            } elseif (str_contains($subLow, 'interior')) {
                                $authoritativeTheme = 'interior';
                            } elseif (str_contains($subLow, 'texigo') || str_contains($subLow, 'taxi')) {
                                $authoritativeTheme = 'texigo';
                            } elseif (str_contains($subLow, 'construction') || str_contains($subLow, 'build')) {
                                $authoritativeTheme = 'construction';
                            }
                        }

                        if (!empty($authoritativeTheme)) {
                            if (in_array($authoritativeTheme, ['interior', 'interiorcraft', 'interior_template', 'interior_agency'])) $authoritativeTheme = 'interior';
                            elseif (in_array($authoritativeTheme, ['texigo', 'taxigo', 'texigo_agency', 'texigo_theme', 'taxi', 'tex'])) $authoritativeTheme = 'texigo';
                            elseif (in_array($authoritativeTheme, ['construction', 'buildcraft', 'construction_agency', 'construction_theme', 'build'])) $authoritativeTheme = 'construction';
                            elseif (in_array($authoritativeTheme, ['evently', 'evently_theme', 'event', 'events'])) $authoritativeTheme = 'evently';
                            elseif (in_array($authoritativeTheme, ['digital_agency', 'agency', 'design_agency', 'agency_template'])) $authoritativeTheme = 'digital_agency';

                            $currentSettingTheme = strtolower(trim($setting->template_type ?? ''));
                            if (in_array($currentSettingTheme, ['interior', 'interiorcraft', 'interior_template', 'interior_agency'])) $currentSettingTheme = 'interior';
                            elseif (in_array($currentSettingTheme, ['texigo', 'taxigo', 'texigo_agency', 'texigo_theme', 'taxi', 'tex'])) $currentSettingTheme = 'texigo';
                            elseif (in_array($currentSettingTheme, ['construction', 'buildcraft', 'construction_agency', 'construction_theme', 'build'])) $currentSettingTheme = 'construction';
                            elseif (in_array($currentSettingTheme, ['evently', 'evently_theme', 'event', 'events'])) $currentSettingTheme = 'evently';
                            elseif (in_array($currentSettingTheme, ['digital_agency', 'agency', 'design_agency', 'agency_template'])) $currentSettingTheme = 'digital_agency';

                            $templateAlreadyMatches = ($currentSettingTheme === $authoritativeTheme);
                            if (!$templateAlreadyMatches) {
                                // Template switched: set target theme and heal theme defaults
                                $setting->template_type = $authoritativeTheme;
                                $setting->healThemeDefaults($authoritativeTheme);
                                try { $setting->save(); } catch (\Throwable $ex) {}
                            } else {
                                if ($setting->template_type !== $authoritativeTheme) {
                                    $setting->template_type = $authoritativeTheme;
                                    try { $setting->save(); } catch (\Throwable $ex) {}
                                }
                                if ($authoritativeTheme !== 'digital_agency') {
                                    $setting->healThemeDefaults($authoritativeTheme);
                                }
                            }

                            // Automatically synchronize company name, email, and phone with the customer's actual business data
                            $compName = !empty($cust->company_name) ? $cust->company_name : (!empty($cust->name) ? $cust->name : null);
                            $dirty = false;
                            if (!empty($compName) && (empty($setting->site_title) || $setting->site_title === 'DesignAGENCY' || $setting->site_title === 'Digital Agency')) {
                                $setting->site_title = $compName;
                                $dirty = true;
                            }
                            if (!empty($cust->email) && (empty($setting->email) || $setting->email === 'info@designagency.com')) {
                                $setting->email = $cust->email;
                                $dirty = true;
                            }
                            if (!empty($cust->phone) && (empty($setting->phone) || $setting->phone === '+1 (234) 567-890')) {
                                $setting->phone = $cust->phone;
                                $dirty = true;
                            }
                            if ($dirty) {
                                try { $setting->save(); } catch (\Throwable $ex) {}
                            }

                            if ($purchase && $purchase->template_slug !== $authoritativeTheme) {
                                $purchase->template_slug = $authoritativeTheme;
                                $purchase->template_name = ucfirst(str_replace('_', ' ', $authoritativeTheme));
                                try { $purchase->save(); } catch (\Throwable $ex) {}
                            }
                        }
                    }
                }

                if (!$setting) {
                    $targetTemplate = 'digital_agency';
                    try {
                        if (\Illuminate\Support\Facades\Schema::hasTable('wb_customers')) {
                            $cust = WbCustomer::find($customerId);
                            if ($cust) {
                                $sub = strtolower($cust->subdomain ?? '');
                                $purch = \App\Models\WebsiteBuilder\WbTemplatePurchase::where('customer_id', $cust->id)->orWhere('customer_email', $cust->email)->latest()->first();
                                if ($purch && !empty($purch->template_slug) && $purch->template_slug !== 'digital_agency') {
                                    $targetTemplate = $purch->template_slug;
                                } elseif (str_contains($sub, 'interior')) {
                                    $targetTemplate = 'interior';
                                } elseif (str_contains($sub, 'texigo') || str_contains($sub, 'taxi')) {
                                    $targetTemplate = 'texigo';
                                } elseif (str_contains($sub, 'construction') || str_contains($sub, 'build')) {
                                    $targetTemplate = 'construction';
                                } elseif (str_contains($sub, 'evently') || str_contains($sub, 'event')) {
                                    $targetTemplate = 'evently';
                                }

                                if (!empty($cust->email) && \Illuminate\Support\Facades\Schema::hasTable('wb_template_purchases')) {
                                    $purchase = WbTemplatePurchase::where(function($q) use ($cust) {
                                        if (!empty($cust->id)) $q->where('customer_id', $cust->id);
                                        if (!empty($cust->email)) $q->orWhere('customer_email', $cust->email)->orWhereRaw('LOWER(customer_email) = ?', [strtolower($cust->email)]);
                                    })->latest()->first();
                                    if ($purchase && !empty($purchase->template_slug)) {
                                        $pslug = strtolower($purchase->template_slug);
                                        if (in_array($pslug, ['interior', 'interiorcraft', 'interior_template'])) $targetTemplate = 'interior';
                                        elseif (in_array($pslug, ['texigo', 'taxigo', 'texigo_agency', 'texigo_theme', 'taxi'])) $targetTemplate = 'texigo';
                                        elseif (in_array($pslug, ['construction', 'buildcraft', 'construction_agency', 'construction_theme', 'build'])) $targetTemplate = 'construction';
                                        elseif (in_array($pslug, ['evently', 'evently_theme', 'event'])) $targetTemplate = 'evently';
                                    }
                                }
                            }
                        }
                    } catch (\Throwable $ex) {}

                    $targetTemplate = self::normalizeTemplateSlug($targetTemplate);
                    $setting = self::resolveDummyInstance($targetTemplate, $customerId);
                    $setting->customer_id = $customerId;
                    $setting->template_type = $targetTemplate;
                    try {
                        $setting->save();
                    } catch (\Throwable $ex) {}
                }
            }
        } catch (\Throwable $e) {
            $setting = null;
        }

        if (!$setting) {
            $setting = self::createDefaultInstance($customerId);
        }

        return $setting;
    }

    public static function createDefaultInstance($customerId = null): self
    {
        $setting = new self();
        $setting->template_type = 'digital_agency';
        if ($customerId) {
            $setting->customer_id = $customerId;
            try {
                $cust = WbCustomer::find($customerId);
                if ($cust) {
                    $setting->site_title = $cust->company_name ?: ($cust->name . ' Agency');
                    $setting->email = $cust->email ?: 'info@designagency.com';
                    $setting->phone = $cust->phone ?: '+1 (234) 567-890';
                }
            } catch (\Throwable $e) {}
        }
        if (empty($setting->site_title)) {
            $setting->site_title = 'DesignAGENCY';
        }
        if (empty($setting->email)) {
            $setting->email = 'info@designagency.com';
        }
        if (empty($setting->phone)) {
            $setting->phone = '+1 (234) 567-890';
        }
        $setting->address = '123 Design Street, Creative City, CA 90403';
        $setting->hero_badge = 'Creative Digital Solutions';
        $setting->hero_title = "Increase Your\nCustomers Loyalty\nand Satisfaction";
        $setting->hero_subtitle = 'We help businesses like yours earn more customers, stand out from competitors, and grow your revenue.';
        $setting->hero_image = 'assets/website_builder/Templates/Digital_agency/hero_banner.png';
        $setting->primary_btn_text = 'Get Started';
        $setting->primary_btn_url = '#contact';
        $setting->secondary_btn_text = 'View Our Work';
        $setting->secondary_btn_url = '#portfolio';
        $setting->stats_data = [
            ['number' => '8+',   'label' => 'Years of Experience'],
            ['number' => '120+', 'label' => 'Projects Completed'],
            ['number' => '98%',  'label' => 'Client Satisfaction'],
            ['number' => '24/7', 'label' => 'Support Available'],
        ];
        $setting->services_data = [
            ['icon' => 'fa-laptop-code',     'title' => 'Web Design',       'desc' => 'Beautiful, modern, and responsive websites that drive results.', 'image' => 'assets/website_builder/wb_card_agency.png'],
            ['icon' => 'fa-layer-group',     'title' => 'UI/UX Design',     'desc' => 'User-centered designs that create seamless digital experiences.', 'image' => 'assets/website_builder/wb_card_portfolio.png'],
            ['icon' => 'fa-bezier-curve',    'title' => 'Branding',         'desc' => 'Unique brand identities that make your business memorable.', 'image' => 'assets/website_builder/wb_card_ecommerce.png'],
            ['icon' => 'fa-bullhorn',        'title' => 'Digital Marketing','desc' => 'Data-driven marketing strategies that boost your visibility.', 'image' => 'assets/website_builder/wb_card_startup.png'],
            ['icon' => 'fa-magnifying-glass','title' => 'SEO Optimization', 'desc' => 'Improve your search rankings and drive organic traffic.', 'image' => 'assets/website_builder/wb_card_events.png'],
            ['icon' => 'fa-mobile-screen',   'title' => 'App Development',  'desc' => 'Powerful and scalable apps for iOS & Android platforms.', 'image' => 'assets/website_builder/wb_card_restaurant.png'],
            ['icon' => 'fa-cart-shopping',   'title' => 'E-Commerce Solutions','desc' => 'High-converting online stores with seamless checkout.', 'image' => 'assets/website_builder/wb_card_ecommerce.png'],
            ['icon' => 'fa-cloud',           'title' => 'Cloud & DevOps',   'desc' => 'Fast, resilient cloud hosting and CI/CD automation.', 'image' => 'assets/website_builder/wb_card_startup.png'],
            ['icon' => 'fa-chart-pie',       'title' => 'Analytics & CRO',  'desc' => 'Turn visitor insights into measurable conversion growth.', 'image' => 'assets/website_builder/wb_card_agency.png'],
        ];
        $setting->portfolio_data = [
            ['title' => 'Fintech Website Redesign', 'category' => 'Web Design • UI/UX',          'image' => 'assets/website_builder/wb_card_agency.png',    'link' => '#'],
            ['title' => 'E-commerce Website',       'category' => 'Web Design • E-commerce',      'image' => 'assets/website_builder/wb_card_ecommerce.png', 'link' => '#'],
            ['title' => 'Mobile Banking App',       'category' => 'UI/UX Design • Mobile App',   'image' => 'assets/website_builder/wb_card_startup.png',   'link' => '#'],
            ['title' => 'Brand Identity Design',    'category' => 'Branding • Graphic Design',   'image' => 'assets/website_builder/wb_card_portfolio.png', 'link' => '#'],
            ['title' => 'Travel Website',           'category' => 'Web Design • UI/UX',          'image' => 'assets/website_builder/wb_card_events.png',    'link' => '#'],
            ['title' => 'Fitness App Design',       'category' => 'UI/UX Design • Mobile App',   'image' => 'assets/website_builder/wb_card_startup.png',   'link' => '#'],
            ['title' => 'SaaS Dashboard Design',    'category' => 'UI/UX Design • Web App',      'image' => 'assets/website_builder/wb_card_restaurant.png','link' => '#'],
            ['title' => 'Digital Marketing Campaign','category' => 'Marketing • Social Media',   'image' => 'assets/website_builder/wb_card_agency.png',    'link' => '#'],
            ['title' => 'Restaurant Website',       'category' => 'Web Design • E-commerce',      'image' => 'assets/website_builder/wb_card_ecommerce.png', 'link' => '#'],
        ];
        $setting->testimonials_data = [
            ['name' => 'John Smith',    'role' => 'CEO, Fineva',       'rating' => 5, 'comment' => 'DesignAGENCY transformed our website and brand identity. The team is professional, creative, and results-driven!', 'avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=200&auto=format&fit=crop'],
            ['name' => 'Sarah Johnson', 'role' => 'Marketing Director, Digitech', 'rating' => 5, 'comment' => 'Amazing experience from start to finish. They understood our needs and delivered beyond our expectations.', 'avatar' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=200&auto=format&fit=crop'],
            ['name' => 'David Brown',   'role' => 'Founder, Shopious', 'rating' => 5, 'comment' => 'Their designs are modern, clean, and user-friendly. Our customers love the new experience!', 'avatar' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?q=80&w=200&auto=format&fit=crop'],
            ['name' => 'Emily Watson',  'role' => 'VP Product, CloudScale', 'rating' => 5, 'comment' => 'Our SaaS conversion rate doubled within 60 days of launching the redesigned web platform!', 'avatar' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=200&auto=format&fit=crop'],
            ['name' => 'Arjun Mehta',   'role' => 'Co-Founder, PayFlow', 'rating' => 5, 'comment' => 'Responsive communication, crisp UI systems, and rock-solid engineering from day one.', 'avatar' => 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?q=80&w=200&auto=format&fit=crop'],
            ['name' => 'Claire Dupont', 'role' => 'Brand Lead, Lumiere', 'rating' => 5, 'comment' => 'They captured our brand voice effortlessly and built an e-commerce flagship our buyers adore.', 'avatar' => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?q=80&w=200&auto=format&fit=crop'],
        ];
        $setting->about_hero_title = 'We Are A Creative Digital Solutions Agency';
        $setting->about_hero_subtitle = 'We help brands thrive in the digital world through innovative design, smart strategy, and cutting-edge technology.';
        $setting->about_hero_image = 'assets/website_builder/agency_team_meeting.png';
        $setting->story_title = 'Our Journey Started With A Simple Idea';
        $setting->story_text = "DesignAGENCY was founded in 2016 with a mission to empower businesses with smart digital solutions. What began as a small team of creatives has grown into a full-service agency trusted by clients worldwide.\n\nWe believe in building long-term relationships with our clients by delivering measurable results and exceptional experiences.";
        $setting->mission_vision_data = [
            ['title' => 'Our Mission', 'desc' => 'To deliver innovative digital solutions that help businesses grow, connect, and succeed in a competitive world.', 'icon' => 'fa-crosshairs'],
            ['title' => 'Our Vision',  'desc' => 'To be a global leader in digital innovation, known for creativity, reliability, and measurable impact.',  'icon' => 'fa-eye'],
            ['title' => 'Our Values',  'desc' => 'Client Success First, Innovation & Creativity, Integrity & Transparency, Quality & Excellence.',       'icon' => 'fa-gem'],
        ];
        $setting->team_members_data = [
            ['name' => 'Michael Roberts', 'role' => 'Founder & CEO',        'image' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=400&auto=format&fit=crop'],
            ['name' => 'Sarah Johnson',   'role' => 'Creative Director',     'image' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=400&auto=format&fit=crop'],
            ['name' => 'Daniel Smith',    'role' => 'Head of Development',  'image' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?q=80&w=400&auto=format&fit=crop'],
            ['name' => 'Jessica Brown',   'role' => 'Marketing Manager',     'image' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=400&auto=format&fit=crop'],
            ['name' => 'Liam Carter',     'role' => 'Lead UI/UX Architect', 'image' => 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?q=80&w=400&auto=format&fit=crop'],
            ['name' => 'Sophia Chen',     'role' => 'SEO & Growth Strategist','image' => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?q=80&w=400&auto=format&fit=crop'],
            ['name' => 'Noah Patel',      'role' => 'Full-Stack Engineer',   'image' => 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?q=80&w=400&auto=format&fit=crop'],
        ];
        $setting->contact_title = "Ready to Grow Your Business?";
        $setting->contact_subtitle = "Let's work together to create something amazing for your brand.";
        $setting->contact_image = "assets/website_builder/Templates/Digital_agency/contact_footer.png";
        $setting->faqs_data = [
            ['q' => 'How soon can we start our project?', 'a' => 'Once we understand your requirements, we can typically start within 2–3 business days.'],
            ['q' => 'What information do you need to get started?', 'a' => 'We will need your brand assets, project goals, target audience, and any content guidelines.'],
            ['q' => 'Do you offer ongoing support?', 'a' => 'Yes! We offer comprehensive maintenance, updates, and ongoing digital strategy support.'],
            ['q' => 'How do I know if my project is a good fit?', 'a' => 'Feel free to send us a quick message or book a discovery call, and our team will evaluate your needs!'],
        ];
        $setting->footer_text = 'We are a creative digital agency helping businesses grow with modern design, development & marketing solutions.';
        $setting->footer_quick_links = [
            ['title' => 'Home',       'url' => '#'],
            ['title' => 'About Us',   'url' => '#about'],
            ['title' => 'Portfolio',  'url' => '#portfolio'],
            ['title' => 'Contact Us', 'url' => '#contact'],
        ];
        $setting->footer_legal_links = [
            ['title' => 'Privacy Policy',     'url' => '#privacy'],
            ['title' => 'Terms & Conditions', 'url' => '#terms'],
            ['title' => 'Disclaimer',         'url' => '#disclaimer'],
            ['title' => 'Refund Policy',      'url' => '#refund'],
        ];
        $setting->template_type = $setting->template_type ?: 'digital_agency';
        self::applyEditableSectionDefaults($setting, 'digital_agency', false);

        $setting->blogs_data = [
            [
                'id'          => 1,
                'title'       => '10 Modern UI/UX Trends Shaping Digital Products in 2026',
                'category'    => 'Design & Tech',
                'author'      => 'Michael Roberts',
                'date'        => 'Sep 04, 2026',
                'image'       => 'assets/website_builder/wb_card_agency.png',
                'excerpt'     => 'Discover the top design trends driving higher customer engagement and conversions for digital platforms.',
                'content'     => 'In 2026, user experience design continues to evolve at a breakneck pace. Modern audiences expect seamless performance, vibrant dark-mode aesthetics, micro-interactions, and instant accessibility.',
            ],
            [
                'id'          => 2,
                'title'       => 'How Strategic Branding Drives Revenue Growth for Startups',
                'category'    => 'Branding',
                'author'      => 'Sarah Johnson',
                'date'        => 'Aug 28, 2026',
                'image'       => 'assets/website_builder/wb_card_portfolio.png',
                'excerpt'     => 'Learn how a cohesive brand identity instills trust and establishes a strong competitive advantage.',
                'content'     => 'Branding is far more than just a logo or a color scheme. It is the emotional and psychological connection your business establishes with every client.',
            ],
            [
                'id'          => 3,
                'title'       => 'Maximizing Search Visibility with Data-Driven SEO Tactics',
                'category'    => 'SEO & Marketing',
                'author'      => 'Jessica Brown',
                'date'        => 'Aug 15, 2026',
                'image'       => 'assets/website_builder/wb_card_startup.png',
                'excerpt'     => 'A complete guide to optimizing site speed, technical SEO, and organic ranking strategies.',
                'content'     => 'Organic search traffic remains one of the highest-converting marketing channels available today. By focusing on technical site architecture, keyword relevance, and high-quality informative content, businesses can secure reliable long-term visibility.',
            ],
            [
                'id'          => 4,
                'title'       => 'Building High-Converting SaaS Landing Pages in 2026',
                'category'    => 'Conversion',
                'author'      => 'Liam Carter',
                'date'        => 'Aug 02, 2026',
                'image'       => 'assets/website_builder/wb_card_ecommerce.png',
                'excerpt'     => 'Learn the layout hierarchy, social proof placement, and speed tactics that double signups.',
                'content'     => 'High-converting landing pages pair crisp value propositions with interactive product previews and frictionless onboarding flows.',
            ],
            [
                'id'          => 5,
                'title'       => 'Why Mobile-First Performance Matters for Every Brand',
                'category'    => 'Engineering',
                'author'      => 'Noah Patel',
                'date'        => 'Jul 22, 2026',
                'image'       => 'assets/website_builder/wb_card_events.png',
                'excerpt'     => 'Core Web Vitals, WebP optimization, and responsive micro-interactions explained.',
                'content'     => 'Over 70% of web traffic originates on mobile devices. Sub-second page loads directly improve retention and search rankings.',
            ],
            [
                'id'          => 6,
                'title'       => 'Scaling Omnichannel Campaigns with AI Analytics',
                'category'    => 'Growth',
                'author'      => 'Sophia Chen',
                'date'        => 'Jul 10, 2026',
                'image'       => 'assets/website_builder/wb_card_restaurant.png',
                'excerpt'     => 'Unify paid search, social media, and email attribution for predictable ROI.',
                'content'     => 'Data-backed attribution helps marketing teams allocate budgets toward the highest-converting customer touchpoints.',
            ],
        ];

        return $setting;
    }

    public static function getInteriorDefaults($customerId = null): self
    {
        self::ensureColumnsExist();
        if (!$customerId) {
            return self::getDemoDefaults('interior');
        }
        return self::getDefaults($customerId);
    }

    public static function createInteriorDefaultInstance($customerId = null): self
    {
        $setting = new self();
        $setting->template_type = 'interior';
        if ($customerId) {
            $setting->customer_id = $customerId;
            try {
                $cust = WbCustomer::find($customerId);
                if ($cust) {
                    $setting->site_title = $cust->company_name ?: ($cust->name . ' Studio');
                    $setting->email = $cust->email ?: 'hello@interiorcraft.com';
                    $setting->phone = $cust->phone ?: '+1 (800) 456-7890';
                }
            } catch (\Throwable $e) {}
        }

        if (empty($setting->site_title)) {
            $setting->site_title = 'InterioCRAFT';
        }
        if (empty($setting->email)) {
            $setting->email = 'hello@interiocraft.com';
        }
        if (empty($setting->phone)) {
            $setting->phone = '+1 (234) 567-890';
        }

        $setting->top_announcement = 'Designing spaces. Creating better lives.';
        $setting->address = '123 Design Street, Creative City, CA 94043';
        $setting->hero_badge = 'Our Home';
        $setting->hero_title = "Spaces We Design,\nStories We Create";
        $setting->hero_subtitle = 'Explore our latest interior design projects and see how we turn ideas into beautiful, functional spaces.';
        $setting->hero_image = 'assets/website_builder/Templates/Interior_agency/homepage_hero.png';
        $setting->about_hero_image = 'assets/website_builder/Templates/Interior_agency/aboutus_hero.png';
        $setting->contact_image = 'assets/website_builder/Templates/Interior_agency/contact_footer.png';
        $setting->header_logo = 'assets/website_builder/Templates/Interior_agency/header_logo.png';
        $setting->footer_logo = 'assets/website_builder/Templates/Interior_agency/footer_logo.png';
        $setting->primary_btn_text = 'Start Your Project';
        $setting->primary_btn_url = '#contact';
        $setting->secondary_btn_text = 'Watch Our Story';
        $setting->secondary_btn_url = '#video';
        $setting->services_badge = 'OUR SERVICES';
        $setting->services_title = 'Crafting Exceptional Architectural & Interior Spaces';
        $setting->services_subtitle = 'From spatial planning and 3D renderings to custom furniture styling, we deliver tailored interior design services.';
        $setting->portfolio_badge = 'OUR PORTFOLIO';
        $setting->portfolio_title = 'Spaces We Design, Stories We Create';
        $setting->portfolio_subtitle = 'Explore our latest interior design projects and see how we turn ideas into beautiful, functional spaces.';
        $setting->portfolio_hero_image = 'assets/website_builder/Templates/Interior_agency/portfolio_hero.png';

        $setting->stats_data = [
            ['number' => '250+', 'label' => 'Projects Completed', 'icon' => 'fa-house'],
            ['number' => '98%',  'label' => 'Client Satisfaction',  'icon' => 'fa-star'],
            ['number' => '120+', 'label' => 'Happy Homeowners',   'icon' => 'fa-users'],
        ];

        $setting->services_data = [
            [
                'title' => 'Residential Design',
                'desc'  => 'Bespoke living rooms, luxury master suites, modern kitchens, and private estate interiors.',
                'image' => 'assets/website_builder/Templates/Interior_agency/service_residential.png',
                'icon'  => 'fa-couch'
            ],
            [
                'title' => 'Commercial Architecture',
                'desc'  => 'Sophisticated office spaces, luxury retail boutiques, hospitality suites, and corporate lounges.',
                'image' => 'assets/website_builder/Templates/Interior_agency/service_commercial.png',
                'icon'  => 'fa-building'
            ],
            [
                'title' => 'Space Planning & Layout',
                'desc'  => 'Optimizing spatial ergonomics, natural light flow, structural layouts, and functional zoning.',
                'image' => 'assets/website_builder/Templates/Interior_agency/service_planning.png',
                'icon'  => 'fa-ruler-combined'
            ],
            [
                'title' => 'Custom Furniture & Styling',
                'desc'  => 'Handcrafted timber pieces, curated textiles, custom lighting fixtures, and art curation.',
                'image' => 'assets/website_builder/Templates/Interior_agency/service_styling.png',
                'icon'  => 'fa-pen-ruler'
            ],
            [
                'title' => 'Lighting & Smart Home Design',
                'desc'  => 'Architectural lighting plans, automated ambient controls, and smart space integrations.',
                'image' => 'assets/website_builder/Templates/Interior_agency/service_smart_home.png',
                'icon'  => 'fa-lightbulb'
            ],
            [
                'title' => 'Landscape & Outdoor Living',
                'desc'  => 'Luxury patio concepts, terrace styling, outdoor lounges, and biophilic garden designs.',
                'image' => 'assets/website_builder/Templates/Interior_agency/service_landscape.png',
                'icon'  => 'fa-tree'
            ],
            [
                'title' => 'Modular Kitchen & Wardrobes',
                'desc'  => 'Ergonomic German-hardware kitchens, walk-in closets, and seamless concealed cabinetry.',
                'image' => 'https://images.unsplash.com/photo-1556911220-bff31c812dba?q=80&w=800&auto=format&fit=crop',
                'icon'  => 'fa-kitchen-set'
            ],
            [
                'title' => '3D Visualization & Walkthroughs',
                'desc'  => 'Photorealistic 3D renders and virtual tours before construction begins.',
                'image' => 'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?q=80&w=800&auto=format&fit=crop',
                'icon'  => 'fa-cubes'
            ],
            [
                'title' => 'Turnkey Renovation & Fit-Out',
                'desc'  => 'End-to-end civil, electrical, flooring, and bespoke finishing under one roof.',
                'image' => 'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?q=80&w=800&auto=format&fit=crop',
                'icon'  => 'fa-paint-roller'
            ],
        ];

        $setting->portfolio_data = [
            [
                'title'    => 'Modern Living Room',
                'category' => 'Residential',
                'desc'     => 'A perfect blend of comfort and style.',
                'image'    => 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?q=80&w=800&auto=format&fit=crop',
                'icon'     => 'fa-house'
            ],
            [
                'title'    => 'Elegant Modular Kitchen',
                'category' => 'Residential',
                'desc'     => 'Functional design for modern homes.',
                'image'    => 'https://images.unsplash.com/photo-1556911220-e15b29be8c8f?q=80&w=800&auto=format&fit=crop',
                'icon'     => 'fa-utensils'
            ],
            [
                'title'    => 'Modern Office Space',
                'category' => 'Commercial',
                'desc'     => 'Productive spaces for growing businesses.',
                'image'    => 'https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=800&auto=format&fit=crop',
                'icon'     => 'fa-building'
            ],
            [
                'title'    => 'Luxury Bedroom',
                'category' => 'Residential',
                'desc'     => 'A peaceful retreat for your everyday life.',
                'image'    => 'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?q=80&w=800&auto=format&fit=crop',
                'icon'     => 'fa-bed'
            ],
            [
                'title'    => 'Stylish Restaurant',
                'category' => 'Hospitality',
                'desc'     => 'Inviting spaces that leave a lasting impression.',
                'image'    => 'https://images.unsplash.com/photo-1554118811-1e0d58224f24?q=80&w=800&auto=format&fit=crop',
                'icon'     => 'fa-utensils'
            ],
            [
                'title'    => 'Retail Store Design',
                'category' => 'Commercial',
                'desc'     => 'Creative interiors for modern brands.',
                'image'    => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?q=80&w=800&auto=format&fit=crop',
                'icon'     => 'fa-bag-shopping'
            ],
            [
                'title'    => 'Bathroom Makeover',
                'category' => 'Renovation',
                'desc'     => 'Transforming spaces with elegant details.',
                'image'    => 'https://images.unsplash.com/photo-1584622650111-993a426fbf0a?q=80&w=800&auto=format&fit=crop',
                'icon'     => 'fa-shower'
            ],
            [
                'title'    => 'Home Styling',
                'category' => 'Interior Styling',
                'desc'     => 'Thoughtful details that make a difference.',
                'image'    => 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?q=80&w=800&auto=format&fit=crop',
                'icon'     => 'fa-couch'
            ],
            [
                'title'    => 'Outdoor Living Space',
                'category' => 'Space Planning',
                'desc'     => 'Beautiful spaces beyond your walls.',
                'image'    => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?q=80&w=800&auto=format&fit=crop',
                'icon'     => 'fa-tree'
            ],
        ];

        $setting->testimonials_data = [
            [
                'name'    => 'Eleanor Vance',
                'role'    => 'Homeowner, Manhattan Penthouse',
                'comment' => 'InterioCRAFT transformed our raw penthouse shell into a warm, breathtaking sanctuary. Their attention to custom wood detailing and lighting flow is unparalleled.',
                'avatar'  => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=200&auto=format&fit=crop'
            ],
            [
                'name'    => 'Marcus Sterling',
                'role'    => 'Founder, Sterling Capital',
                'comment' => 'From initial 3D renderings to final furniture delivery, the execution was flawless. Our corporate headquarters now radiates prestige and ergonomic comfort.',
                'avatar'  => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=200&auto=format&fit=crop'
            ],
            [
                'name'    => 'Ananya Rao',
                'role'    => 'Villa Owner, Jubilee Hills',
                'comment' => 'Every room feels cohesive, airy, and timeless. Their turnkey fit-out team delivered two weeks ahead of schedule!',
                'avatar'  => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=200&auto=format&fit=crop'
            ],
            [
                'name'    => 'Daniel Brooks',
                'role'    => 'Restaurateur, Bistro Verde',
                'comment' => 'Our dining room acoustics and warm architectural lighting doubled guest dwell time and compliments.',
                'avatar'  => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?q=80&w=200&auto=format&fit=crop'
            ],
            [
                'name'    => 'Sophia Kapoor',
                'role'    => 'Boutique Hotelier',
                'comment' => 'Custom walnut millwork and curated linen palettes gave every suite a five-star signature look.',
                'avatar'  => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?q=80&w=200&auto=format&fit=crop'
            ],
            [
                'name'    => 'Vikram Malhotra',
                'role'    => 'Tech Executive',
                'comment' => 'The 3D walkthrough matched the finished home down to the last brass fixture. Truly world-class studio.',
                'avatar'  => 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?q=80&w=200&auto=format&fit=crop'
            ],
        ];

        $setting->team_members_data = [
            ['name' => 'Priya Sharma',  'role' => 'Founder & Principal Designer', 'image' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=400&auto=format&fit=crop'],
            ['name' => 'Rahul Mehta',   'role' => 'Creative Director & Architect', 'image' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=400&auto=format&fit=crop'],
            ['name' => 'Anjali Verma',  'role' => 'Head of Spatial Styling',     'image' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=400&auto=format&fit=crop'],
            ['name' => 'Daniel Smith',  'role' => 'Project & Fit-Out Manager',    'image' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?q=80&w=400&auto=format&fit=crop'],
            ['name' => 'Meera Nair',    'role' => 'Senior Lighting Specialist',   'image' => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?q=80&w=400&auto=format&fit=crop'],
            ['name' => 'Arjun Kapoor',  'role' => '3D Visualization Lead',        'image' => 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?q=80&w=400&auto=format&fit=crop'],
            ['name' => 'Kavya Menon',   'role' => 'Bespoke Furniture Curator',    'image' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?q=80&w=400&auto=format&fit=crop'],
        ];

        $setting->contact_title = 'Ready to Transform Your Space?';
        $setting->contact_subtitle = "Let's work together to create a space that reflects your style and enhances your everyday life.";
        $setting->footer_text = 'We create beautiful, functional spaces that reflect your style and improve your everyday living.';
        
        $setting->blogs_data = [
            [
                'id'          => 1,
                'title'       => '10 Architectural & Interior Design Trends for 2026',
                'category'    => 'Interior & Styling',
                'author'      => 'Eleanor Vance',
                'date'        => 'Sep 14, 2026',
                'image'       => 'assets/website_builder/Templates/Interior_agency/service_residential.png',
                'excerpt'     => 'Discover spatial layouts, organic textures, and minimalist luxury concepts transforming modern residential homes.',
                'content'     => 'Interior design in 2026 emphasizes spatial harmony, natural lighting, and sustainable timber materials. Combining ergonomic furniture layouts with warm ambient tones creates serene living environments.',
            ],
            [
                'id'          => 2,
                'title'       => 'How Space Planning Enhances Ergonomic Office Environments',
                'category'    => 'Commercial Spatial',
                'author'      => 'Marcus Sterling',
                'date'        => 'Aug 30, 2026',
                'image'       => 'assets/website_builder/Templates/Interior_agency/service_commercial.png',
                'excerpt'     => 'Learn how thoughtful layout zoning and acoustic partitions improve employee productivity and corporate prestige.',
                'content'     => 'Corporate workplace design is shifting towards fluid hybrid spaces. Strategic zoning and acoustic walling balance privacy with collaborative team spaces.',
            ],
            [
                'id'          => 3,
                'title'       => 'Maximizing Natural Light & Mood Lighting in Living Spaces',
                'category'    => 'Lighting Design',
                'author'      => 'InterioCRAFT Design Team',
                'date'        => 'Aug 18, 2026',
                'image'       => 'assets/website_builder/Templates/Interior_agency/service_smart_home.png',
                'excerpt'     => 'A complete guide to architectural lighting layers, warm LED dimming, and window placement.',
                'content'     => 'Lighting dictates spatial mood and visual scale. Layering ambient downlights with accent LED strips brings depth and elegance to any room.',
            ],
            [
                'id'          => 4,
                'title'       => 'Warm Minimalism: Balancing Wood, Stone & Linen Textures',
                'category'    => 'Materials',
                'author'      => 'Priya Sharma',
                'date'        => 'Aug 05, 2026',
                'image'       => 'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?q=80&w=800&auto=format&fit=crop',
                'excerpt'     => 'Create inviting minimalist rooms using natural oak, travertine stone, and layered linen fabrics.',
                'content'     => 'Warm minimalism blends clean architectural lines with tactile organic materials so rooms feel both curated and lived-in.',
            ],
            [
                'id'          => 5,
                'title'       => 'Smart Kitchen Layouts for Modern Urban Apartments',
                'category'    => 'Kitchen Design',
                'author'      => 'Rahul Mehta',
                'date'        => 'Jul 24, 2026',
                'image'       => 'https://images.unsplash.com/photo-1556911220-bff31c812dba?q=80&w=800&auto=format&fit=crop',
                'excerpt'     => 'Hidden storage, island ergonomics, and durable quartz countertops for compact luxury kitchens.',
                'content'     => 'Efficient work triangles and concealed pantry cabinetry maximize usable counter space in contemporary apartments.',
            ],
            [
                'id'          => 6,
                'title'       => 'Biophilic Interiors: Bringing Calm Greenery Indoors',
                'category'    => 'Wellness Spaces',
                'author'      => 'Anjali Verma',
                'date'        => 'Jul 12, 2026',
                'image'       => 'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?q=80&w=800&auto=format&fit=crop',
                'excerpt'     => 'How indoor planters, courtyard views, and natural ventilation elevate daily wellbeing.',
                'content'     => 'Integrating living greenery and natural cross-ventilation reduces stress and softens hard architectural surfaces.',
            ],
        ];

        self::applyEditableSectionDefaults($setting, 'interior', false);
        return $setting;
    }

    public static function getTexigoDefaults($customerId = null): self
    {
        self::ensureColumnsExist();
        if (!$customerId) {
            return self::getDemoDefaults('texigo');
        }
        return self::getDefaults($customerId);
    }

    public static function createTexigoDefaultInstance($customerId = null): self
    {
        $setting = new self();
        $setting->template_type = 'texigo';
        if ($customerId) {
            $setting->customer_id = $customerId;
            try {
                $cust = WbCustomer::find($customerId);
                if ($cust) {
                    $setting->site_title = $cust->company_name ?: ($cust->name . ' TaxiGo');
                    $setting->email = $cust->email ?: 'hello@taxigo.com';
                    $setting->phone = $cust->phone ?: '+1 (234) 567-890';
                }
            } catch (\Throwable $e) {}
        }

        if (empty($setting->site_title)) {
            $setting->site_title = 'TaxiGo';
        }
        if (empty($setting->email)) {
            $setting->email = 'hello@taxigo.com';
        }
        if (empty($setting->phone)) {
            $setting->phone = '+1 (234) 567-890';
        }

        $setting->top_announcement = '🚖 #1 Trusted Taxi Service';
        $setting->address = '123 Mobility Way, City Center, NY 10001';
        $setting->hero_badge = '🚖 #1 Trusted Taxi Service';
        $setting->hero_title = "Your Journey\nOur Priority";
        $setting->hero_subtitle = 'Reliable. Safe. Affordable. Get where you need to go with comfort and peace of mind.';
        $setting->hero_image = 'assets/website_builder/Templates/Texigo_agency/herobanner_image.png';
        $setting->about_hero_image = 'assets/website_builder/Templates/Texigo_agency/herobanner_image.png';
        $setting->contact_image = 'https://images.unsplash.com/photo-1511527656417-089b6a6f5d1e?q=80&w=1200&auto=format&fit=crop';
        $setting->header_logo = 'assets/website_builder/Templates/Texigo_agency/header_logo.png';
        $setting->footer_logo = 'assets/website_builder/Templates/Texigo_agency/footer_logo.png';
        $setting->primary_btn_text = 'Book Your Ride';
        $setting->primary_btn_url = '#book';
        $setting->secondary_btn_text = 'Explore Services';
        $setting->secondary_btn_url = '#services';
        $setting->services_badge = 'OUR SERVICES';
        $setting->services_title = "Reliable & Comfortable\nMobility Services";
        $setting->services_subtitle = 'Quick city rides, airport transfers, outstation trips, corporate travel, and parcel delivery.';
        $setting->portfolio_badge = 'OUR FLEET';
        $setting->portfolio_title = "Rides For\nEvery Moment";
        $setting->portfolio_subtitle = 'Safe. Reliable. Affordable. Get where you need to go with comfort and peace of mind.';
        $setting->portfolio_hero_image = 'assets/website_builder/Templates/Texigo_agency/herobanner_image.png';

        $setting->stats_data = [
            ['number' => '8+',    'label' => 'Years of Experience',   'icon' => 'fa-users'],
            ['number' => '250K+', 'label' => 'Rides Completed',       'icon' => 'fa-car'],
            ['number' => '98%',   'label' => 'Customer Satisfaction', 'icon' => 'fa-star'],
            ['number' => '50+',   'label' => 'Professional Drivers',  'icon' => 'fa-user-tie'],
        ];

        $setting->services_data = [
            [
                'title' => 'City Rides',
                'desc'  => 'Quick and affordable rides within the city.',
                'image' => 'assets/website_builder/Templates/Texigo_agency/services/service_city_rides.png',
                'icon'  => 'fa-city'
            ],
            [
                'title' => 'Airport Transfers',
                'desc'  => 'On-time pickups and drop-offs for stress-free travel.',
                'image' => 'assets/website_builder/Templates/Texigo_agency/services/service_airport_transfers.png',
                'icon'  => 'fa-plane-departure'
            ],
            [
                'title' => 'Outstation Trips',
                'desc'  => 'Comfortable long-distance rides to any destination.',
                'image' => 'assets/website_builder/Templates/Texigo_agency/services/service_outstation_trips.png',
                'icon'  => 'fa-route'
            ],
            [
                'title' => 'Corporate Travel',
                'desc'  => 'Reliable and executive rides for business professionals.',
                'image' => 'assets/website_builder/Templates/Texigo_agency/services/service_corporate_travel.png',
                'icon'  => 'fa-briefcase'
            ],
            [
                'title' => 'Parcel Delivery',
                'desc'  => 'Fast, express, and secure local delivery service.',
                'image' => 'assets/website_builder/Templates/Texigo_agency/services/service_parcel_delivery.png',
                'icon'  => 'fa-box'
            ],
            [
                'title' => 'Luxury Chauffeur Service',
                'desc'  => 'Premium high-end vehicles with professional chauffeurs for VIP travel.',
                'image' => 'assets/website_builder/Templates/Texigo_agency/service_luxury.png',
                'icon'  => 'fa-user-tie'
            ],
            [
                'title' => 'Wedding & Event Fleet',
                'desc'  => 'Coordinated luxury cars and guest shuttles for weddings and grand events.',
                'image' => 'https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?q=80&w=800&auto=format&fit=crop',
                'icon'  => 'fa-champagne-glasses'
            ],
            [
                'title' => 'Hourly City Rentals',
                'desc'  => 'Flexible multi-stop hourly cab packages for shopping and meetings.',
                'image' => 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?q=80&w=800&auto=format&fit=crop',
                'icon'  => 'fa-clock'
            ],
            [
                'title' => 'EV Green Cabs',
                'desc'  => 'Whisper-quiet zero-emission electric sedans for eco-conscious commuters.',
                'image' => 'https://images.unsplash.com/photo-1593941707882-a5bba14938c7?q=80&w=800&auto=format&fit=crop',
                'icon'  => 'fa-bolt'
            ],
        ];

        $setting->portfolio_data = [
            [
                'title'    => 'Hatchback',
                'category' => 'Economical',
                'desc'     => 'Ideal for solo riders or small quick city commutes.',
                'image'    => 'https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?q=80&w=800&auto=format&fit=crop',
                'seats'    => '4 Seats',
                'bags'     => '2 Bags',
                'icon'     => 'fa-car-side'
            ],
            [
                'title'    => 'Sedan',
                'category' => 'Comfort',
                'desc'     => 'Spacious and smooth rides for daily travel.',
                'image'    => 'https://images.unsplash.com/photo-1550355291-bbee04a92027?q=80&w=800&auto=format&fit=crop',
                'seats'    => '4 Seats',
                'bags'     => '3 Bags',
                'icon'     => 'fa-car'
            ],
            [
                'title'    => 'SUV',
                'category' => 'Family & XL',
                'desc'     => 'Extra space for big families and luggage.',
                'image'    => 'https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?q=80&w=800&auto=format&fit=crop',
                'seats'    => '6 Seats',
                'bags'     => '4 Bags',
                'icon'     => 'fa-truck-monster'
            ],
            [
                'title'    => 'Premium',
                'category' => 'Luxury',
                'desc'     => 'Executive luxury cars for VIP corporate travel.',
                'image'    => 'https://images.unsplash.com/photo-1563720223185-11003d516935?q=80&w=800&auto=format&fit=crop',
                'seats'    => '4 Seats',
                'bags'     => '3 Bags',
                'icon'     => 'fa-car-rear'
            ],
            [
                'title'    => 'Electric Sedan',
                'category' => 'Eco EV',
                'desc'     => 'Whisper-quiet zero-emission EVs for smooth city commutes.',
                'image'    => 'https://images.unsplash.com/photo-1593941707882-a5bba14938c7?q=80&w=800&auto=format&fit=crop',
                'seats'    => '4 Seats',
                'bags'     => '3 Bags',
                'icon'     => 'fa-bolt'
            ],
            [
                'title'    => 'Luxury Van',
                'category' => 'Group Travel',
                'desc'     => 'Spacious 8-seater executive van for group & airport transfers.',
                'image'    => 'https://images.unsplash.com/photo-1519641471654-76ce0107ad1b?q=80&w=800&auto=format&fit=crop',
                'seats'    => '8 Seats',
                'bags'     => '6 Bags',
                'icon'     => 'fa-van-shuttle'
            ],
            [
                'title'    => 'Executive Limo',
                'category' => 'Chauffeur VIP',
                'desc'     => 'Flagship chauffeur-driven limousine for weddings & VIPs.',
                'image'    => 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?q=80&w=800&auto=format&fit=crop',
                'seats'    => '4 Seats',
                'bags'     => '4 Bags',
                'icon'     => 'fa-crown'
            ],
        ];

        $setting->testimonials_data = [
            [
                'name'    => 'Emily Carter',
                'role'    => 'Frequent Traveler',
                'comment' => 'TaxiGo made my airport transfer so easy and stress-free. Drivers are always punctual and polite!',
                'avatar'  => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=200&auto=format&fit=crop'
            ],
            [
                'name'    => 'James Walker',
                'role'    => 'Business Executive',
                'comment' => 'Reliable, professional, and affordable. The best taxi mobility service in the city!',
                'avatar'  => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=200&auto=format&fit=crop'
            ],
            [
                'name'    => 'Sophia Lee',
                'role'    => 'Regular Customer',
                'comment' => 'Great service and very clean cars. I always choose TaxiGo for my family trips!',
                'avatar'  => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=200&auto=format&fit=crop'
            ],
            [
                'name'    => 'Karthik Nair',
                'role'    => 'Corporate Travel Manager',
                'comment' => 'Automated monthly billing and zero-cancellation pickups make TaxiGo ideal for our executive team.',
                'avatar'  => 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?q=80&w=200&auto=format&fit=crop'
            ],
            [
                'name'    => 'Olivia Bennett',
                'role'    => 'Weekend Explorer',
                'comment' => 'Booked an outstation SUV for our hill-station trip — spotless interior and super courteous driver.',
                'avatar'  => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?q=80&w=200&auto=format&fit=crop'
            ],
            [
                'name'    => 'David Morales',
                'role'    => 'Daily Commuter',
                'comment' => 'Their EV Green Cabs arrive in under 4 minutes every morning with transparent upfront fares.',
                'avatar'  => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?q=80&w=200&auto=format&fit=crop'
            ],
        ];

        $setting->team_members_data = [
            ['name' => 'Priya Sharma',  'role' => 'Chief Operating Officer',   'image' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=400&auto=format&fit=crop'],
            ['name' => 'Rahul Mehta',   'role' => 'Founder & Fleet Director',  'image' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=400&auto=format&fit=crop'],
            ['name' => 'Anjali Verma',  'role' => 'Head of Customer Success',  'image' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=400&auto=format&fit=crop'],
            ['name' => 'Daniel Smith',  'role' => 'Head of Dispatch Tech',     'image' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?q=80&w=400&auto=format&fit=crop'],
            ['name' => 'Vikram Rao',    'role' => 'Safety & Compliance Lead',  'image' => 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?q=80&w=400&auto=format&fit=crop'],
            ['name' => 'Neha Gupta',    'role' => 'Corporate Accounts Head',   'image' => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?q=80&w=400&auto=format&fit=crop'],
            ['name' => 'Rohan Das',     'role' => 'EV Fleet Specialist',       'image' => 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?q=80&w=400&auto=format&fit=crop'],
        ];

        $setting->contact_title = 'Ready to Book Your Next Ride?';
        $setting->contact_subtitle = 'Safe Rides. Happy Journeys. Always.';
        $setting->footer_text = 'Providing safe, reliable, and comfortable transportation for everyone, anytime, anywhere.';

        $setting->fare_calculator_data = [
            'badge'    => 'CAB FARE CALCULATOR',
            'title'    => 'Estimate Your Trip Fare',
            'subtitle' => 'Instant, transparent pricing with no hidden charges. Select your route and vehicle.',
            'vehicles' => [
                ['name' => 'Sedan',          'rate' => 20, 'base_fare' => 50,  'seats' => '4 Seats', 'bags' => '3 Bags', 'icon' => 'fa-car'],
                ['name' => 'SUV',            'rate' => 30, 'base_fare' => 50,  'seats' => '6 Seats', 'bags' => '4 Bags', 'icon' => 'fa-truck-monster'],
                ['name' => 'Premium',        'rate' => 50, 'base_fare' => 50,  'seats' => '4 Seats', 'bags' => '3 Bags', 'icon' => 'fa-crown'],
                ['name' => 'Hatchback',      'rate' => 15, 'base_fare' => 50,  'seats' => '4 Seats', 'bags' => '2 Bags', 'icon' => 'fa-car-side'],
                ['name' => 'Electric Sedan', 'rate' => 18, 'base_fare' => 45,  'seats' => '4 Seats', 'bags' => '3 Bags', 'icon' => 'fa-bolt'],
                ['name' => 'Luxury Van',     'rate' => 42, 'base_fare' => 80,  'seats' => '8 Seats', 'bags' => '6 Bags', 'icon' => 'fa-van-shuttle'],
                ['name' => 'Executive Limo', 'rate' => 75, 'base_fare' => 120, 'seats' => '4 Seats', 'bags' => '4 Bags', 'icon' => 'fa-gem'],
            ],
        ];

        $setting->blogs_data = [
            [
                'id'          => 1,
                'title'       => '5 Essential Safety Tips for Night Cab Rides',
                'category'    => 'Safety & Security',
                'author'      => 'TaxiGo Team',
                'date'        => 'Sep 10, 2026',
                'image'       => 'assets/website_builder/Templates/Texigo_agency/services/service_city_rides.png',
                'excerpt'     => 'Discover how TaxiGo ensures passengers remain safe and secure during late-night city transfers.',
                'content'     => 'Passenger safety is our highest priority. All TaxiGo vehicles undergo weekly safety inspections, GPS route tracking, and vetted background-checked drivers.',
            ],
            [
                'id'          => 2,
                'title'       => 'How to Book Airport Transfers Stress-Free',
                'category'    => 'Travel Guide',
                'author'      => 'Airport Operations',
                'date'        => 'Aug 29, 2026',
                'image'       => 'assets/website_builder/Templates/Texigo_agency/services/service_airport_transfers.png',
                'excerpt'     => 'Plan your flight departures with on-time cab dispatch and transparent luggage capacity estimates.',
                'content'     => 'Never miss a flight again with automated flight-tracking ride dispatching. Our drivers monitor real-time flight arrival times for seamless pickups.',
            ],
            [
                'id'          => 3,
                'title'       => 'Why Electric Vehicles are the Future of Urban Fleet',
                'category'    => 'Mobility Tech',
                'author'      => 'Fleet Manager',
                'date'        => 'Aug 18, 2026',
                'image'       => 'assets/website_builder/Templates/Texigo_agency/services/service_corporate_travel.png',
                'excerpt'     => 'Transitioning to eco-friendly electric rides to reduce carbon footprints and lower ride fares.',
                'content'     => 'Clean mobility is transforming city transit. Electric vehicle fleets deliver whisper-quiet rides while significantly lowering operating costs.',
            ],
            [
                'id'          => 4,
                'title'       => 'Weekend Outstation Road Trips: Best Routes & Tips',
                'category'    => 'Outstation',
                'author'      => 'Travel Desk',
                'date'        => 'Aug 04, 2026',
                'image'       => 'assets/website_builder/Templates/Texigo_agency/services/service_outstation_trips.png',
                'excerpt'     => 'Plan comfortable multi-city road trips with transparent per-kilometer cab packages.',
                'content'     => 'Whether heading to hill stations or coastal resorts, booking a dedicated outstation SUV guarantees comfort and flexible stops.',
            ],
            [
                'id'          => 5,
                'title'       => 'Express Same-Day Parcel Delivery for Local Businesses',
                'category'    => 'Logistics',
                'author'      => 'Dispatch Team',
                'date'        => 'Jul 21, 2026',
                'image'       => 'assets/website_builder/Templates/Texigo_agency/services/service_parcel_delivery.png',
                'excerpt'     => 'Fast door-to-door courier rides with live GPS tracking and instant proof of delivery.',
                'content'     => 'Local retailers and offices rely on on-demand parcel cabs for urgent documents and fragile packages across the city.',
            ],
            [
                'id'          => 6,
                'title'       => 'Executive Chauffeur Etiquette for Corporate Events',
                'category'    => 'VIP Travel',
                'author'      => 'VIP Operations',
                'date'        => 'Jul 09, 2026',
                'image'       => 'assets/website_builder/Templates/Texigo_agency/service_luxury.png',
                'excerpt'     => 'How trained chauffeurs and luxury sedans elevate client hospitality.',
                'content'     => 'Punctual arrivals, immaculately maintained sedans, and discreet professional drivers make every executive transfer effortless.',
            ],
        ];

        self::applyEditableSectionDefaults($setting, 'texigo', false);
        return $setting;
    }

    // =========================================================
    // CONSTRUCTION THEME METHODS
    // =========================================================

    public static function getConstructionDefaults($customerId = null): self
    {
        self::ensureColumnsExist();
        if (!$customerId) {
            return self::getDemoDefaults('construction');
        }
        return self::getDefaults($customerId);
    }

    public static function createConstructionDefaultInstance($customerId = null): self
    {
        $setting = new self();
        $setting->template_type = 'construction';
        if ($customerId) {
            $setting->customer_id = $customerId;
            try {
                $cust = WbCustomer::find($customerId);
                if ($cust) {
                    $setting->site_title = $cust->company_name ?: ($cust->name . ' Construction');
                    $setting->email = $cust->email ?: 'hello@buildcraft.com';
                    $setting->phone = $cust->phone ?: '+1 (800) BUILD-IT';
                }
            } catch (\Throwable $e) {}
        }

        if (empty($setting->site_title)) $setting->site_title = 'BuildCraft Construction';
        if (empty($setting->email))      $setting->email      = 'info@buildcraft.com';
        if (empty($setting->phone))      $setting->phone      = '+1 (234) 567-890';

        $setting->top_announcement  = '🏗️ Constructing a Better Tomorrow';
        $setting->address           = '123 Construction Avenue, New York, NY 10001';
        $setting->hero_badge        = '🛡️ Trusted Construction Partner';
        $setting->hero_title        = "Building Stronger Futures";
        $setting->hero_subtitle     = 'Reliable construction, renovation, and infrastructure solutions built on quality, safety, and trust. We turn visions into extraordinary spaces.';
        $setting->hero_image        = 'assets/website_builder/Templates/Construction_agency/construction_herobanner.png';
        $setting->about_hero_image  = 'assets/website_builder/Templates/Construction_agency/construction_herobanner.png';
        $setting->contact_image     = 'assets/website_builder/Templates/Construction_agency/construction_footercta.png';
        $setting->header_logo       = 'assets/website_builder/Templates/Construction_agency/header_logo.png';
        $setting->footer_logo       = 'assets/website_builder/Templates/Construction_agency/footer_logo.png';
        $setting->logo_type         = 'image';
        $setting->primary_btn_text  = 'Get a Quote';
        $setting->primary_btn_url   = '#contact';
        $setting->secondary_btn_text = 'Explore Our Work';
        $setting->secondary_btn_url  = '#projects';
        $setting->services_badge     = 'OUR SERVICES';
        $setting->services_title     = "Comprehensive Construction &\nEngineering Services";
        $setting->services_subtitle  = 'Delivering top-tier building construction, architectural design, structural engineering, and renovation solutions.';
        $setting->portfolio_badge    = 'OUR PROJECTS';
        $setting->portfolio_title    = "Projects Built For\nEvery Need";
        $setting->portfolio_subtitle = 'Explore our construction portfolio showcasing commercial, residential, and industrial engineering excellence.';
        $setting->portfolio_hero_image = 'assets/website_builder/Templates/Construction_agency/construction_herobanner.png';

        $setting->stats_data = [
            ['number' => '15+',   'label' => 'Years of Experience', 'icon' => 'fa-users'],
            ['number' => '320+',  'label' => 'Projects Completed', 'icon' => 'fa-file-lines'],
            ['number' => '98%',   'label' => 'Client Satisfaction', 'icon' => 'fa-star'],
            ['number' => '24/7',  'label' => 'Project Support',     'icon' => 'fa-headset'],
        ];

        $setting->services_data = [
            [
                'title' => 'Residential Construction',
                'desc'  => 'Dream homes built with precision.',
                'image' => 'assets/website_builder/Templates/Construction_agency/service_residential.png',
                'icon'  => 'fa-house'
            ],
            [
                'title' => 'Commercial Buildings',
                'desc'  => 'Functional spaces for growing businesses.',
                'image' => 'assets/website_builder/Templates/Construction_agency/service_commercial.png',
                'icon'  => 'fa-building'
            ],
            [
                'title' => 'Road & Infrastructure',
                'desc'  => 'Building stronger communities.',
                'image' => 'assets/website_builder/Templates/Construction_agency/service_infra.png',
                'icon'  => 'fa-road'
            ],
            [
                'title' => 'Renovation & Remodeling',
                'desc'  => 'Transforming spaces for a better tomorrow.',
                'image' => 'https://images.unsplash.com/photo-1581094794329-c8112a89af12?q=80&w=600&auto=format&fit=crop',
                'icon'  => 'fa-hammer'
            ],
            [
                'title' => 'Project Management',
                'desc'  => 'On-time. On-budget. Beyond expectations.',
                'image' => 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?q=80&w=600&auto=format&fit=crop',
                'icon'  => 'fa-clipboard-check'
            ],
            [
                'title' => 'Structural Engineering & Design',
                'desc'  => 'Advanced structural calculations, foundation design, and architectural engineering.',
                'image' => 'assets/website_builder/Templates/Construction_agency/service_structural.png',
                'icon'  => 'fa-drafting-compass'
            ],
            [
                'title' => 'Green & Solar Buildings',
                'desc'  => 'LEED-certified sustainable structures with rooftop solar and rainwater harvesting.',
                'image' => 'https://images.unsplash.com/photo-1509391366360-2e959784a276?q=80&w=600&auto=format&fit=crop',
                'icon'  => 'fa-solar-panel'
            ],
            [
                'title' => 'Industrial Warehousing',
                'desc'  => 'Heavy-duty steel structures, logistics hubs, and manufacturing plants.',
                'image' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?q=80&w=600&auto=format&fit=crop',
                'icon'  => 'fa-warehouse'
            ],
            [
                'title' => 'Interior Civil & Fit-Out',
                'desc'  => 'Precision MEP, flooring, acoustic partitions, and turnkey commercial interiors.',
                'image' => 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?q=80&w=600&auto=format&fit=crop',
                'icon'  => 'fa-trowel-bricks'
            ],
        ];

        $setting->portfolio_data = [
            [
                'title'    => 'Skyline Residences',
                'category' => 'Residential',
                'desc'     => 'Luxury residential towers with panoramic city views and eco-friendly design.',
                'image'    => 'https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?q=80&w=800&auto=format&fit=crop',
                'year'     => '2024',
                'location' => 'New York, USA'
            ],
            [
                'title'    => 'Harmony Office Tower',
                'category' => 'Commercial',
                'desc'     => 'Modern 30-story commercial tower featuring smart energy management.',
                'image'    => 'https://images.unsplash.com/photo-1486325212027-8081e485255e?q=80&w=800&auto=format&fit=crop',
                'year'     => '2023',
                'location' => 'Chicago, USA'
            ],
            [
                'title'    => 'Riverside Bridge',
                'category' => 'Infrastructure',
                'desc'     => 'Iconic suspension bridge connecting key transit corridors.',
                'image'    => 'assets/website_builder/Templates/Construction_agency/service_infra.png',
                'year'     => '2023',
                'location' => 'Austin, USA'
            ],
            [
                'title'    => 'Modern Family Villa',
                'category' => 'Luxury',
                'desc'     => 'Bespoke luxury estate with custom architectural finishes and private gardens.',
                'image'    => 'assets/website_builder/Templates/Construction_agency/service_residential.png',
                'year'     => '2022',
                'location' => 'Miami, USA'
            ],
            [
                'title'    => 'GreenTech Factory',
                'category' => 'Industrial',
                'desc'     => 'Sustainable high-tech manufacturing plant built to LEED Gold standards.',
                'image'    => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?q=80&w=800&auto=format&fit=crop',
                'year'     => '2022',
                'location' => 'Dallas, USA'
            ],
            [
                'title'    => 'Metro Tech Park',
                'category' => 'Commercial',
                'desc'     => 'Smart glass corporate campus with solar canopies and central atrium.',
                'image'    => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?q=80&w=800&auto=format&fit=crop',
                'year'     => '2024',
                'location' => 'Seattle, USA'
            ],
            [
                'title'    => 'Horizon Medical Center',
                'category' => 'Healthcare',
                'desc'     => 'Multi-specialty hospital wing engineered with seismic base isolation.',
                'image'    => 'https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?q=80&w=800&auto=format&fit=crop',
                'year'     => '2024',
                'location' => 'Boston, USA'
            ],
            [
                'title'    => 'Harborview Pier Plaza',
                'category' => 'Infrastructure',
                'desc'     => 'Marine-grade waterfront promenade and mixed-use retail pavilion.',
                'image'    => 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?q=80&w=800&auto=format&fit=crop',
                'year'     => '2023',
                'location' => 'San Diego, USA'
            ],
        ];

        $setting->testimonials_data = [
            [
                'name'    => 'James Anderson',
                'role'    => 'Commercial Client',
                'comment' => 'BuildCraft made our commercial tower project so easy and stress-free. Highly recommended!',
                'avatar'  => 'assets/website_builder/Templates/Construction_agency/team_1.png'
            ],
            [
                'name'    => 'Sophia Martinez',
                'role'    => 'Project Director',
                'comment' => 'Reliable, affordable, and always on time. The best construction partner in the country!',
                'avatar'  => 'assets/website_builder/Templates/Construction_agency/team_2.png'
            ],
            [
                'name'    => 'Robert Wilson',
                'role'    => 'Real Estate Developer',
                'comment' => 'Professional engineers and excellent project delivery. Truly a great experience!',
                'avatar'  => 'assets/website_builder/Templates/Construction_agency/team_3.png'
            ],
            [
                'name'    => 'Elena Brooks',
                'role'    => 'Hospitality Group Director',
                'comment' => 'Their structural quality and zero-delay milestone tracking saved us months on our resort build.',
                'avatar'  => 'assets/website_builder/Templates/Construction_agency/team_4.png'
            ],
            [
                'name'    => 'Rajesh Sharma',
                'role'    => 'Industrial Park Owner',
                'comment' => 'Transparent budgeting and top-notch site safety across our 80,000 sq ft logistics warehouse.',
                'avatar'  => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=200&auto=format&fit=crop'
            ],
            [
                'name'    => 'Hannah Reed',
                'role'    => 'Custom Homeowner',
                'comment' => 'From foundation to final handover, BuildCraft turned our architectural blueprint into reality.',
                'avatar'  => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=200&auto=format&fit=crop'
            ],
        ];

        $setting->team_members_data = [
            [
                'name'   => 'Michael Carter',
                'role'   => 'Founder & CEO',
                'image'  => 'assets/website_builder/Templates/Construction_agency/team_1.png',
                'social' => ['linkedin' => '#', 'facebook' => '#', 'twitter' => '#', 'instagram' => '#']
            ],
            [
                'name'   => 'Sarah Mitchell',
                'role'   => 'Chief Operating Officer',
                'image'  => 'assets/website_builder/Templates/Construction_agency/team_2.png',
                'social' => ['linkedin' => '#', 'facebook' => '#', 'twitter' => '#', 'instagram' => '#']
            ],
            [
                'name'   => 'David Thompson',
                'role'   => 'Head of Engineering',
                'image'  => 'assets/website_builder/Templates/Construction_agency/team_3.png',
                'social' => ['linkedin' => '#', 'facebook' => '#', 'twitter' => '#', 'instagram' => '#']
            ],
            [
                'name'   => 'Emily Davis',
                'role'   => 'Chief Architect',
                'image'  => 'assets/website_builder/Templates/Construction_agency/team_4.png',
                'social' => ['linkedin' => '#', 'facebook' => '#', 'twitter' => '#', 'instagram' => '#']
            ],
            [
                'name'   => 'Robert Hayes',
                'role'   => 'Structural Lead',
                'image'  => 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?q=80&w=400&auto=format&fit=crop',
                'social' => ['linkedin' => '#', 'facebook' => '#', 'twitter' => '#', 'instagram' => '#']
            ],
            [
                'name'   => 'Laura Jenkins',
                'role'   => 'Site Safety Director',
                'image'  => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?q=80&w=400&auto=format&fit=crop',
                'social' => ['linkedin' => '#', 'facebook' => '#', 'twitter' => '#', 'instagram' => '#']
            ],
            [
                'name'   => 'Marcus Cole',
                'role'   => 'Senior Project Manager',
                'image'  => 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?q=80&w=400&auto=format&fit=crop',
                'social' => ['linkedin' => '#', 'facebook' => '#', 'twitter' => '#', 'instagram' => '#']
            ],
        ];

        $setting->about_hero_title    = 'More Than Just Construction We Build Better Lives';
        $setting->about_hero_subtitle = 'BuildCraft committed to delivering exceptional construction solutions for residential, commercial, and infrastructure projects.';
        $setting->story_title         = 'Building Excellence Since 2008';
        $setting->story_text          = 'BuildCraft was founded with a single mission: to redefine construction standards through safety, precision, and architectural innovation. Today, we stand as an industry leader delivering landmark residential towers, commercial headquarters, and essential infrastructure across the country.';
        $setting->contact_title       = 'Let’s Build Something Great Together';
        $setting->contact_subtitle    = 'Have a project in mind? Contact our engineering and project management team today.';
        $setting->footer_text         = 'We create spaces that inspire, strengthen communities, and build a brighter tomorrow.';

        $setting->construction_data = [
            'project_types' => ['Residential', 'Commercial', 'Infrastructure', 'Luxury', 'Industrial'],
            'specializations' => [
                ['icon' => 'fa-shield-halved', 'title' => 'Safety First',      'desc' => 'Strict zero-hazard safety protocols on all construction sites.'],
                ['icon' => 'fa-award',         'title' => 'Integrity & Transparency', 'desc' => 'Clear contracts, upfront pricing, and open communication.'],
                ['icon' => 'fa-clock',         'title' => 'On-Time Delivery',  'desc' => 'Consistently meeting completion deadlines with precision.'],
                ['icon' => 'fa-star',          'title' => 'Quality in Every Detail', 'desc' => 'Rigorous quality assurance from foundation to final inspection.'],
                ['icon' => 'fa-handshake',     'title' => 'Customer Satisfaction', 'desc' => 'Dedicated project manager for seamless client collaboration.'],
                ['icon' => 'fa-leaf',          'title' => 'Sustainable Growth', 'desc' => 'Eco-friendly building materials and energy-efficient designs.'],
            ],
        ];

        $setting->blogs_data = [
            [
                'id'          => 1,
                'title'       => 'Modern Sustainable Building Materials for 2026',
                'category'    => 'Green Construction',
                'author'      => 'BuildCraft Team',
                'date'        => 'Sep 12, 2026',
                'image'       => 'assets/website_builder/Templates/Construction_agency/service_commercial.png',
                'excerpt'     => 'Exploring eco-friendly concrete, solar roofs, and smart insulation materials for commercial projects.',
                'content'     => 'Sustainable engineering is transforming modern commercial developments. Eco-friendly concrete mixtures and solar cladding reduce energy footprint during construction.',
            ],
            [
                'id'          => 2,
                'title'       => 'Key Steps in Commercial Building Project Management',
                'category'    => 'Project Planning',
                'author'      => 'Lead Engineer',
                'date'        => 'Aug 30, 2026',
                'image'       => 'assets/website_builder/Templates/Construction_agency/service_infra.png',
                'excerpt'     => 'From initial site surveys to structural compliance: how we deliver multi-million projects on schedule.',
                'content'     => 'Strict project milestones, BIM structural modeling, and daily safety inspections ensure complex skyscraper builds finish on time and within budget.',
            ],
            [
                'id'          => 3,
                'title'       => 'Safety Protocols Every Site Supervisor Must Follow',
                'category'    => 'Site Safety',
                'author'      => 'Safety Director',
                'date'        => 'Aug 19, 2026',
                'image'       => 'assets/website_builder/Templates/Construction_agency/service_residential.png',
                'excerpt'     => 'Maintaining zero-accident site safety with equipment checks and daily compliance protocols.',
                'content'     => 'Safety is non-negotiable on any construction job site. Protective gear enforcement and structural scaffolding checks protect crew and visitors.',
            ],
            [
                'id'          => 4,
                'title'       => 'BIM Modeling: Eliminating Cost Overruns Before Groundbreak',
                'category'    => 'Engineering',
                'author'      => 'David Thompson',
                'date'        => 'Aug 04, 2026',
                'image'       => 'assets/website_builder/Templates/Construction_agency/service_structural.png',
                'excerpt'     => 'How 3D digital twins detect structural clashes and optimize material scheduling.',
                'content'     => 'Building Information Modeling lets architects, structural engineers, and contractors coordinate every beam and utility conduit before pouring concrete.',
            ],
            [
                'id'          => 5,
                'title'       => 'Smart Concrete & Seismic Resilience in High-Rise Towers',
                'category'    => 'Innovation',
                'author'      => 'Robert Hayes',
                'date'        => 'Jul 20, 2026',
                'image'       => 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?q=80&w=800&auto=format&fit=crop',
                'excerpt'     => 'Modern reinforcement alloys and damping foundations built to endure extreme weather.',
                'content'     => 'High-performance concrete mixes and base-isolation systems ensure multi-story commercial towers exceed international safety codes.',
            ],
            [
                'id'          => 6,
                'title'       => 'Renovating Heritage Commercial Buildings Without Losing Charm',
                'category'    => 'Renovation',
                'author'      => 'Emily Davis',
                'date'        => 'Jul 08, 2026',
                'image'       => 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?q=80&w=800&auto=format&fit=crop',
                'excerpt'     => 'Blending classic masonry facades with modern HVAC, glazing, and smart energy systems.',
                'content'     => 'Adaptive reuse preserves architectural heritage while upgrading structural integrity and thermal efficiency for modern tenants.',
            ],
        ];

        self::applyEditableSectionDefaults($setting, 'construction', false);
        return $setting;
    }

    // =========================================================
    // EVENTLY THEME METHODS
    // =========================================================

    public static function getEventlyDefaults($customerId = null): self
    {
        self::ensureColumnsExist();
        if (!$customerId) {
            return self::getDemoDefaults('evently');
        }
        return self::getDefaults($customerId);
    }

    public static function createEventlyDefaultInstance($customerId = null): self
    {
        $setting = new self();
        $setting->template_type = 'evently';
        if ($customerId) {
            $setting->customer_id = $customerId;
            try {
                $cust = WbCustomer::find($customerId);
                if ($cust) {
                    $setting->site_title = $cust->company_name ?: ($cust->name . ' Events');
                    $setting->email = $cust->email ?: 'hello@evently.com';
                    $setting->phone = $cust->phone ?: '+1 (800) EVENT-LY';
                }
            } catch (\Throwable $e) {}
        }

        if (empty($setting->site_title)) $setting->site_title = 'Evently';
        if (empty($setting->email))      $setting->email      = 'info@evently.com';
        if (empty($setting->phone))      $setting->phone      = '+1 (234) 567-890';

        $setting->top_announcement  = '🎉 Creating Unforgettable Moments & Celebrations';
        $setting->address           = '789 Celebration Boulevard, Grand City, CA 90210';
        $setting->hero_badge        = '✨ Premium Event Planners';
        $setting->hero_title        = "Crafting Experiences That Inspire";
        $setting->hero_subtitle     = 'From grand corporate galas and luxury weddings to music festivals and summits, we bring your vision to life.';
        $setting->hero_image        = 'https://images.unsplash.com/photo-1519741497674-611481863552?q=80&w=1200&auto=format&fit=crop';
        $setting->about_hero_image  = 'https://images.unsplash.com/photo-1511795409834-ef04bbd61622?q=80&w=1200&auto=format&fit=crop';
        $setting->contact_image     = 'https://images.unsplash.com/photo-1519741497674-611481863552?q=80&w=1200&auto=format&fit=crop';
        $setting->primary_btn_text  = 'Book Consultation';
        $setting->primary_btn_url   = '#contact';
        $setting->secondary_btn_text = 'Explore Events';
        $setting->secondary_btn_url  = '#events';
        $setting->services_badge     = 'OUR SERVICES';
        $setting->services_title     = "Full-Service Event Planning &\nProduction Services";
        $setting->services_subtitle  = 'We craft extraordinary experiences for weddings, corporate galas, private parties, and live concerts.';
        $setting->portfolio_badge    = 'OUR EVENTS';
        $setting->portfolio_title    = "Events We've\nBrought to Life";
        $setting->portfolio_subtitle = 'Browse our portfolio of unforgettable events — from intimate weddings to grand corporate galas.';
        $setting->portfolio_hero_image = 'https://images.unsplash.com/photo-1519741497674-611481863552?q=80&w=1200&auto=format&fit=crop';

        $setting->stats_data = [
            ['number' => '500+',  'label' => 'Events Organized', 'icon' => 'fa-calendar-check'],
            ['number' => '100%',  'label' => 'Client Satisfaction', 'icon' => 'fa-heart'],
            ['number' => '15+',   'label' => 'Years Experience', 'icon' => 'fa-trophy'],
            ['number' => '50k+',  'label' => 'Happy Guests', 'icon' => 'fa-face-smile'],
        ];

        $setting->impact_features_data = [
            ['title' => "Creative\nPlanning",     'icon' => 'fa-wand-magic-sparkles'],
            ['title' => "Dedicated\nSupport",     'icon' => 'fa-users-gear'],
            ['title' => "Customizable\nPackages", 'icon' => 'fa-box-open'],
            ['title' => "Seamless\nExecution",    'icon' => 'fa-heart'],
        ];

        $setting->why_eyebrow = 'WHY CHOOSE EVENTLY';
        $setting->why_script_text = "Your Vision\nOur Passion";
        $setting->why_title = "More Than Events,\nWe Create Experiences";
        $setting->why_desc = 'We combine creativity, expertise, and passion to deliver events that leave a lasting impression.';
        $setting->why_image = 'assets/website_builder/Templates/Evently/why_evently.png';
        $setting->why_bullets_data = [
            ['icon' => 'fa-bullseye', 'text' => 'Personalized Planning'],
            ['icon' => 'fa-lightbulb', 'text' => 'Innovative Concepts'],
            ['icon' => 'fa-handshake', 'text' => 'Trusted Network'],
            ['icon' => 'fa-scale-balanced', 'text' => 'Stress-Free Execution'],
        ];

        $setting->event_highlight_badge = 'UPCOMING EVENT HIGHLIGHT';
        $setting->event_highlight_title = 'Global Business Summit 2024';
        $setting->event_highlight_location = 'New York, USA';
        $setting->event_highlight_date = '24 - 26 Nov 2024';
        $setting->event_highlight_desc = 'Join industry leaders, innovators, and thinkers for three days of inspiration, networking, and growth.';
        $setting->event_highlight_btn_text = 'Register Now';
        $setting->event_highlight_btn_url = '/contact';
        $setting->event_highlight_image = 'assets/website_builder/Templates/Evently/event_speaker_stage.png';
        $setting->event_highlight_attendees = '500+ Attendees Expected';

        $setting->services_data = [
            [
                'title' => 'Corporate Galas & Summits',
                'desc'  => 'Flawless execution for high-profile business conferences and award galas.',
                'image' => 'https://images.unsplash.com/photo-1511578314322-379afb476865?q=80&w=600&auto=format&fit=crop',
                'icon'  => 'fa-building-columns'
            ],
            [
                'title' => 'Luxury Weddings',
                'desc'  => 'Bespoke wedding planning, floral design, lighting, and guest experiences.',
                'image' => 'https://images.unsplash.com/photo-1519741497674-611481863552?q=80&w=600&auto=format&fit=crop',
                'icon'  => 'fa-gem'
            ],
            [
                'title' => 'Concerts & Festivals',
                'desc'  => 'Stage production, sound engineering, artist management, and crowd logistics.',
                'image' => 'https://images.unsplash.com/photo-1470225620780-dba8ba36b745?q=80&w=600&auto=format&fit=crop',
                'icon'  => 'fa-music'
            ],
            [
                'title' => 'Private Parties & VIP Lounge',
                'desc'  => 'Exclusive birthday bashes, anniversary galas, and VIP private dining.',
                'image' => 'https://images.unsplash.com/photo-1530103862676-de8c9debad1d?q=80&w=600&auto=format&fit=crop',
                'icon'  => 'fa-champagne-glasses'
            ],
            [
                'title' => 'Exhibitions & Trade Shows',
                'desc'  => 'Custom booth designs, interactive displays, and high-footfall event coordination.',
                'image' => 'assets/website_builder/Templates/Evently/service_exhibition.png',
                'icon'  => 'fa-display'
            ],
            [
                'title' => 'Catering & Gourmet Dining',
                'desc'  => 'Curated multi-course banquet menus, mixology bars, and gourmet dining experiences.',
                'image' => 'assets/website_builder/Templates/Evently/service_catering.png',
                'icon'  => 'fa-utensils'
            ],
            [
                'title' => 'Destination Event Logistics',
                'desc'  => 'VIP hospitality, airport transfers, resort buyouts, and concierge guest care.',
                'image' => 'https://images.unsplash.com/photo-1519167758481-83f550bb49b3?q=80&w=600&auto=format&fit=crop',
                'icon'  => 'fa-plane-arrival'
            ],
            [
                'title' => 'Stage Lighting & AV Production',
                'desc'  => 'Concert-grade LED walls, spatial audio, and synchronized light shows.',
                'image' => 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?q=80&w=600&auto=format&fit=crop',
                'icon'  => 'fa-sliders'
            ],
            [
                'title' => 'Brand Activations & Launches',
                'desc'  => 'Experiential pop-ups, red-carpet press walls, and interactive product reveals.',
                'image' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?q=80&w=600&auto=format&fit=crop',
                'icon'  => 'fa-bullhorn'
            ],
        ];

        $setting->portfolio_data = [
            [
                'title'    => 'Annual Global Tech Summit 2024',
                'category' => 'Corporate',
                'desc'     => '3-day International Technology Conference for 2,500+ attendees.',
                'image'    => 'https://images.unsplash.com/photo-1511578314322-379afb476865?q=80&w=800&auto=format&fit=crop',
                'location' => 'San Francisco, CA'
            ],
            [
                'title'    => 'The Royal Estate Wedding',
                'category' => 'Luxury Wedding',
                'desc'     => 'Opulent outdoor fairy-tale wedding with custom glass marquee and orchid arrangements.',
                'image'    => 'https://images.unsplash.com/photo-1519741497674-611481863552?q=80&w=800&auto=format&fit=crop',
                'location' => 'Napa Valley, CA'
            ],
            [
                'title'    => 'Summer Beats Music Fest',
                'category' => 'Festival',
                'desc'     => 'Open-air music festival featuring top international artists and laser show.',
                'image'    => 'https://images.unsplash.com/photo-1470225620780-dba8ba36b745?q=80&w=800&auto=format&fit=crop',
                'location' => 'Austin, TX'
            ],
            [
                'title'    => 'Metropolis Design Expo 2025',
                'category' => 'Exhibition',
                'desc'     => 'Interactive architectural showcase with 120+ custom exhibition pavilions.',
                'image'    => 'assets/website_builder/Templates/Evently/service_exhibition.png',
                'location' => 'Chicago, IL'
            ],
            [
                'title'    => 'Starlight Charity Gala Dinner',
                'category' => 'Private Gala',
                'desc'     => 'Black-tie fundraising evening with Michelin-curated five-course dining.',
                'image'    => 'assets/website_builder/Templates/Evently/service_catering.png',
                'location' => 'New York, NY'
            ],
            [
                'title'    => 'Horizon Rooftop Launch Party',
                'category' => 'Brand Launch',
                'desc'     => 'Immersive VIP product reveal with panoramic skyline lighting and live DJ.',
                'image'    => 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?q=80&w=800&auto=format&fit=crop',
                'location' => 'Miami, FL'
            ],
        ];

        $setting->testimonials_data = [
            [
                'name'    => 'Victoria Sterling',
                'role'    => 'Bride',
                'comment' => 'Evently made our wedding day absolute perfection. Every detail from ceremony lighting to reception music exceeded our dreams!',
                'avatar'  => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=200&auto=format&fit=crop'
            ],
            [
                'name'    => 'Alexander Vance',
                'role'    => 'VP Marketing, Nexus Global',
                'comment' => 'Flawless organization for our corporate summit. The team is professional, creative, and extremely organized.',
                'avatar'  => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=200&auto=format&fit=crop'
            ],
            [
                'name'    => 'Meera & Rohan Kapoor',
                'role'    => 'Destination Wedding Clients',
                'comment' => 'From airport hospitality to the floral mandap and after-party DJ, Evently orchestrated 400 guests effortlessly!',
                'avatar'  => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=200&auto=format&fit=crop'
            ],
            [
                'name'    => 'Liam O\'Connor',
                'role'    => 'Festival Producer',
                'comment' => 'Incredible stage production and crowd logistics. Zero audio hiccups across three full festival nights.',
                'avatar'  => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?q=80&w=200&auto=format&fit=crop'
            ],
            [
                'name'    => 'Chloe Bennett',
                'role'    => 'Brand Director, LuxeCo',
                'comment' => 'Our product launch gala looked straight out of a magazine. Press and VIP guests were blown away.',
                'avatar'  => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?q=80&w=200&auto=format&fit=crop'
            ],
            [
                'name'    => 'Siddharth Verma',
                'role'    => 'Gala Chair, Hope Foundation',
                'comment' => 'Their gourmet catering and lighting ambiance helped us set an all-time fundraising record.',
                'avatar'  => 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?q=80&w=200&auto=format&fit=crop'
            ],
        ];

        $setting->team_members_data = [
            ['name' => 'Priya Sharma',  'role' => 'Founder & Event Producer',     'image' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=400&auto=format&fit=crop'],
            ['name' => 'Rahul Mehta',   'role' => 'Creative & Lighting Director', 'image' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=400&auto=format&fit=crop'],
            ['name' => 'Anjali Verma',  'role' => 'Luxury Wedding Coordinator',   'image' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=400&auto=format&fit=crop'],
            ['name' => 'Daniel Smith',  'role' => 'Stage & AV Operations Manager', 'image' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?q=80&w=400&auto=format&fit=crop'],
            ['name' => 'Elena Rostova', 'role' => 'Floral & Decor Architect',     'image' => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?q=80&w=400&auto=format&fit=crop'],
            ['name' => 'Marcus Grant',  'role' => 'Culinary & Banquet Lead',      'image' => 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?q=80&w=400&auto=format&fit=crop'],
            ['name' => 'Tara Singh',    'role' => 'Guest Experience Director',    'image' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?q=80&w=400&auto=format&fit=crop'],
        ];

        $setting->about_hero_title    = 'We Turn Extraordinary Concepts Into Unforgettable Reality';
        $setting->about_hero_subtitle = 'Evently is a premier full-service event production and management company delivering iconic moments worldwide.';
        $setting->story_title         = 'A Decade of Creating Magic';
        $setting->story_text          = 'Founded with a passion for creative storytelling and precision logistics, Evently has grown into an industry leader in luxury event production.';
        $setting->contact_title       = 'Ready to Plan Your Next Masterpiece Event?';
        $setting->contact_subtitle    = 'Let’s collaborate to design an extraordinary experience for your guests.';
        $setting->footer_text         = 'Creating memorable events, luxury celebrations, and inspiring experiences worldwide.';

        $setting->blogs_data = [
            [
                'id'          => 1,
                'title'       => '10 Wedding Planning Secrets for an Unforgettable Day',
                'category'    => 'Wedding Tips',
                'author'      => 'Evently Team',
                'date'        => 'Sep 15, 2026',
                'image'       => 'https://images.unsplash.com/photo-1519741497674-611481863552?q=80&w=800&auto=format&fit=crop',
                'excerpt'     => 'From venue lighting to live music scheduling: expert tips for seamless luxury weddings.',
                'content'     => 'Planning a dream wedding requires meticulous coordination. Securing top-tier sound, floral arrangements, and guest seating early guarantees peace of mind.',
            ],
            [
                'id'          => 2,
                'title'       => 'How to Host Impactful Corporate Summits & Galas',
                'category'    => 'Corporate Events',
                'author'      => 'Event Director',
                'date'        => 'Aug 28, 2026',
                'image'       => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?q=80&w=800&auto=format&fit=crop',
                'excerpt'     => 'Engage stakeholders and attendees with stage production, keynote audio, and live streaming.',
                'content'     => 'Corporate conferences set the tone for company vision. Cutting-edge AV production and interactive attendee lounges deliver memorable brand experiences.',
            ],
            [
                'id'          => 3,
                'title'       => 'Trending Event Decor & Lighting Styles in 2026',
                'category'    => 'Decor & Styling',
                'author'      => 'Creative Stylist',
                'date'        => 'Aug 14, 2026',
                'image'       => 'https://images.unsplash.com/photo-1527529482837-4698179dc6ce?q=80&w=800&auto=format&fit=crop',
                'excerpt'     => 'Discover ambient uplighting, floral arches, and immersive ceiling installations.',
                'content'     => 'Event styling relies on dramatic lighting and tactile floral textures. Custom stage backdrops transform standard banquet halls into magical settings.',
            ],
            [
                'id'          => 4,
                'title'       => 'Curating Memorable Banquet Menus for 500+ Guests',
                'category'    => 'Catering',
                'author'      => 'Marcus Grant',
                'date'        => 'Aug 01, 2026',
                'image'       => 'assets/website_builder/Templates/Evently/service_catering.png',
                'excerpt'     => 'Balance live culinary stations, dietary inclusivity, and seamless table service.',
                'content'     => 'Great hospitality leaves a lasting impression. Interactive chef stations paired with timed plated service keep large galas running smoothly.',
            ],
            [
                'id'          => 5,
                'title'       => 'Stage Acoustics & Live Streaming for Hybrid Conferences',
                'category'    => 'Production',
                'author'      => 'Daniel Smith',
                'date'        => 'Jul 19, 2026',
                'image'       => 'assets/website_builder/Templates/Evently/service_exhibition.png',
                'excerpt'     => 'Deliver crystal-clear keynote audio and broadcast-grade visuals to global audiences.',
                'content'     => 'Modern summits unite in-person attendees and remote viewers through multi-camera switching and redundant audio rigs.',
            ],
            [
                'id'          => 6,
                'title'       => 'Outdoor Festival Logistics: Crowd Flow & VIP Lounges',
                'category'    => 'Festivals',
                'author'      => 'Priya Sharma',
                'date'        => 'Jul 05, 2026',
                'image'       => 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?q=80&w=800&auto=format&fit=crop',
                'excerpt'     => 'Design intuitive entry gates, shaded hospitality zones, and seamless stage transitions.',
                'content'     => 'Thoughtful site mapping prevents bottlenecks and ensures VIP and general admission guests enjoy every performance.',
            ],
        ];

        self::applyEditableSectionDefaults($setting, 'evently', false);
        return $setting;
    }

    public static function editableSectionDefaults(string $templateType): array
    {
        $templateType = strtolower(trim($templateType));
        if (in_array($templateType, ['interior', 'interiorcraft', 'interior_template', 'interior_agency'])) {
            $templateType = 'interior';
        } elseif (in_array($templateType, ['texigo', 'taxigo', 'texigo_agency', 'texigo_theme', 'taxi', 'tex'])) {
            $templateType = 'texigo';
        } elseif (in_array($templateType, ['construction', 'buildcraft', 'construction_agency', 'construction_theme', 'build'])) {
            $templateType = 'construction';
        } elseif (in_array($templateType, ['evently', 'evently_theme', 'event', 'events'])) {
            $templateType = 'evently';
        } else {
            $templateType = 'digital_agency';
        }

        $shared = [
            'about_primary_btn_text' => 'Our Portfolio',
            'about_primary_btn_url' => '#portfolio',
            'about_secondary_btn_text' => 'Contact Us',
            'about_secondary_btn_url' => '#contact',
            'mission_title' => 'Our Mission',
            'vision_title' => 'Our Vision',
            'values_title' => 'Our Values',
            'team_badge' => 'MEET OUR TEAM',
        ];

        $byTheme = [
            'digital_agency' => [
                'services_badge' => 'WHAT WE DO',
                'services_title' => 'Our Services',
                'services_subtitle' => 'We provide a complete range of design and digital solutions to transform your business.',
                'portfolio_badge' => 'OUR WORK',
                'portfolio_title' => "Our Work Speaks\nFor Itself",
                'portfolio_subtitle' => 'Explore our recent digital agency projects, crafted for high-performing brands.',
                'portfolio_primary_btn_text' => 'Start Your Project',
                'portfolio_primary_btn_url' => '#contact',
                'cta_banner_badge' => "LET'S BUILD TOGETHER",
                'cta_banner_title' => 'Ready to Grow Your Business?',
                'cta_banner_subtitle' => "Let's work together to create something amazing for your brand.",
                'cta_banner_btn_text' => 'Get In Touch',
                'cta_banner_btn_url' => '#contact',
                'testimonials_badge' => 'TESTIMONIALS',
                'testimonials_title' => 'What Our Clients Say',
                'testimonials_subtitle' => "We're proud to have helped so many businesses grow and succeed.",
                'working_hours' => "Monday - Friday: 9:00 AM - 6:00 PM\nSaturday - Sunday: Closed",
                'mission_text' => 'To deliver innovative digital solutions that help businesses grow, connect, and succeed in a competitive world.',
                'vision_text' => 'To be a global leader in digital innovation, known for creativity, reliability, and measurable impact.',
                'values_text' => "Client Success First\nInnovation & Creativity\nIntegrity & Transparency\nQuality & Excellence",
                'helpline_title' => "Ready to Start\nYour Project?",
                'helpline_desc' => "Let's discuss how we can help your business grow with digital solutions.",
                'helpline_btn_text' => 'Get In Touch',
                'helpline_btn_url' => '#contact',
                'team_title' => 'The People Behind Our Success',
                'team_subtitle' => 'Our team is made up of passionate creatives, strategists, and problem-solvers who love turning ideas into reality.',
                'contact_bullets_data' => [
                    ['title' => 'Quick Response', 'text' => 'We reply to all inquiries within 24 hours.'],
                    ['title' => 'Expert Support', 'text' => 'Our team is here to help you 24/7.'],
                    ['title' => 'Start Your Project', 'text' => "Let's turn your ideas into a digital reality."],
                ],
            ],
            'interior' => [
                'services_badge' => 'WHAT WE DO',
                'services_title' => 'Our Interior Design Services',
                'services_subtitle' => 'From concept sketches to the final furnishing touches, we provide end-to-end bespoke interior solutions.',
                'portfolio_badge' => 'OUR PORTFOLIO',
                'portfolio_title' => "Spaces We Design,\nStories We Create",
                'portfolio_subtitle' => 'Explore our recent bespoke residential and commercial interior spaces.',
                'portfolio_primary_btn_text' => 'Explore Spaces',
                'portfolio_primary_btn_url' => '#portfolio',
                'cta_banner_badge' => "LET'S DESIGN TOGETHER",
                'cta_banner_title' => 'Ready to Transform Your Space?',
                'cta_banner_subtitle' => 'Schedule a complimentary interior design consultation with our lead architects today.',
                'cta_banner_btn_text' => 'Get Started Now',
                'cta_banner_btn_url' => '#contact',
                'testimonials_badge' => 'TESTIMONIALS',
                'testimonials_title' => 'What Our Clients Say',
                'testimonials_subtitle' => "We're proud to have helped so many homeowners and businesses create beautiful spaces.",
                'working_hours' => "Monday - Saturday: 9:30 AM - 7:00 PM\nSunday: By Appointment",
                'about_primary_btn_text' => 'Our Portfolio',
                'mission_text' => 'To create functional, beautiful, and meaningful spaces that enhance everyday living.',
                'vision_text' => 'To be a leading global interior design brand, known for innovation, sustainability, and people-centric design.',
                'values_text' => "Client's Happiness First\nCreativity & Innovation\nSustainable Design\nIntegrity & Transparency",
                'helpline_title' => "Have Questions?\nTalk to Us",
                'helpline_desc' => 'Speak with our interior specialists for layout, styling, and project guidance.',
                'helpline_btn_text' => 'Get In Touch',
                'helpline_btn_url' => '#contact',
                'team_title' => 'The People Behind InterioCRAFT',
                'team_subtitle' => 'Our team is made up of passionate designers who believe in creating better living spaces.',
                'contact_bullets_data' => [
                    ['title' => 'Quick Response', 'text' => 'We reply to all inquiries within 24 hours.'],
                    ['title' => 'Expert Support', 'text' => 'Our designers are here to help you 24/7.'],
                    ['title' => 'Plan Your Project', 'text' => 'Let us turn your vision into extraordinary spaces.'],
                ],
            ],
            'texigo' => [
                'services_badge' => 'OUR SERVICES',
                'services_title' => 'Ride for Every Occasion',
                'services_subtitle' => 'Quick city rides, airport transfers, outstation trips, corporate travel, and parcel delivery.',
                'portfolio_badge' => 'OUR FLEET',
                'portfolio_title' => "Rides For\nEvery Moment",
                'portfolio_subtitle' => 'Safe. Reliable. Affordable. Get where you need to go with comfort and peace of mind.',
                'portfolio_primary_btn_text' => 'Book Your Ride',
                'portfolio_primary_btn_url' => '#book',
                'cta_banner_badge' => "LET'S RIDE TOGETHER",
                'cta_banner_title' => "Ready to Book Your Next Ride?",
                'cta_banner_subtitle' => 'Safe Rides. Happy Journeys. Always.',
                'cta_banner_btn_text' => 'Book Now',
                'cta_banner_btn_url' => '#book',
                'testimonials_badge' => 'TESTIMONIALS',
                'testimonials_title' => 'What Our Customers Say',
                'testimonials_subtitle' => 'Real stories from people who ride with TaxiGo every day.',
                'working_hours' => "Monday - Sunday\n24 Hours Available",
                'about_primary_btn_text' => 'Our Services',
                'about_primary_btn_url' => '#services',
                'mission_text' => 'To provide safe, affordable, and convenient rides for everyone.',
                'vision_text' => 'To be the most trusted global mobility platform connecting people.',
                'values_text' => "Customer First\nSafety & Reliability\nTransparency\nInnovation",
                'helpline_title' => "Need Immediate\nAssistance?",
                'helpline_desc' => 'Speak directly with our 24/7 taxi dispatch helpline for quick support.',
                'helpline_btn_text' => 'Call Dispatch Now',
                'helpline_btn_url' => 'tel:9360157880',
                'team_title' => 'The People Behind TaxiGo',
                'team_subtitle' => 'Our team is made up of passionate drivers and coordinators who keep every journey safe.',
                'contact_bullets_data' => [
                    ['title' => 'Quick Response', 'text' => 'We reply to all inquiries within 24 hours.'],
                    ['title' => 'Expert Support', 'text' => 'Our dispatch team is here to help you 24/7.'],
                    ['title' => 'Plan Your Ride', 'text' => 'Let us get you where you need to go, safely.'],
                ],
            ],
            'construction' => [
                'services_badge' => 'OUR SERVICES',
                'services_title' => 'Comprehensive Construction Solutions',
                'services_subtitle' => 'End-to-end construction solutions across residential, commercial, industrial, and infrastructure sectors.',
                'portfolio_badge' => 'OUR PROJECTS',
                'portfolio_title' => "Projects Built For\nEvery Need",
                'portfolio_subtitle' => 'Discover our showcase of completed commercial, residential, industrial, and infrastructure landmark constructions.',
                'portfolio_primary_btn_text' => 'Start Your Project',
                'portfolio_primary_btn_url' => '#contact',
                'cta_banner_badge' => "LET'S BUILD TOGETHER",
                'cta_banner_title' => 'Ready to Build Something Great?',
                'cta_banner_subtitle' => 'Get in touch today for a free consultation and project estimate.',
                'cta_banner_btn_text' => 'Get Free Quote',
                'cta_banner_btn_url' => '#contact',
                'testimonials_badge' => 'TESTIMONIALS',
                'testimonials_title' => 'What Our Clients Say',
                'testimonials_subtitle' => 'Real stories from our valued clients who have built their dreams with us.',
                'working_hours' => "Monday - Saturday: 8:00 AM - 6:00 PM\nSunday: Closed",
                'about_primary_btn_text' => 'Our Services',
                'about_primary_btn_url' => '#services',
                'mission_text' => 'To provide safe, sustainable, and top-tier construction services for everyone, everywhere.',
                'vision_text' => 'To be the most trusted global construction platform, building iconic skylines.',
                'values_text' => "Quality First\nSafety & Reliability\nTransparency\nSustainability",
                'helpline_title' => "Need Immediate\nConsultation?",
                'helpline_desc' => 'Speak directly with our project consultants for estimates and site support.',
                'helpline_btn_text' => 'Get a Quote',
                'helpline_btn_url' => '#contact',
                'team_title' => 'The People Behind BuildCraft',
                'team_subtitle' => 'Our team is made up of passionate individuals who believe in building a safer, stronger world.',
                'contact_bullets_data' => [
                    ['title' => 'Quick Response', 'text' => 'We reply to all inquiries within 24 hours.'],
                    ['title' => 'Expert Support', 'text' => 'Our engineers are here to help you 24/7.'],
                    ['title' => 'Plan Your Project', 'text' => 'Let us turn your vision into extraordinary structures.'],
                ],
            ],
            'evently' => [
                'services_badge' => 'OUR SERVICES',
                'services_title' => 'Crafting Unforgettable Event Experiences',
                'services_subtitle' => 'Corporate galas, luxury weddings, concerts, summits, private VIP dining, and exhibitions.',
                'portfolio_badge' => 'OUR EVENTS',
                'portfolio_title' => "Events We've\nBrought to Life",
                'portfolio_subtitle' => 'Browse our portfolio of unforgettable events - from intimate weddings to grand corporate galas.',
                'portfolio_primary_btn_text' => 'Start Planning',
                'portfolio_primary_btn_url' => '#contact',
                'cta_banner_badge' => 'CELEBRATE WITH US',
                'cta_banner_title' => 'Ready to Plan an Unforgettable Event?',
                'cta_banner_subtitle' => 'Let us craft an extraordinary celebration tailored perfectly to your vision.',
                'cta_banner_btn_text' => 'Book Event Date',
                'cta_banner_btn_url' => '#contact',
                'testimonials_badge' => 'TESTIMONIALS',
                'testimonials_title' => 'What Our Clients Say',
                'testimonials_subtitle' => 'Trusted by thousands of happy clients across all event types.',
                'working_hours' => "Monday - Sunday: 9:00 AM - 8:00 PM\n24/7 Event Coordination Support",
                'about_primary_btn_text' => 'Our Services',
                'mission_text' => 'To create meaningful, beautiful, and unforgettable event experiences that bring people together.',
                'vision_text' => "To be the world's most trusted event management brand known for innovation and people-first planning.",
                'values_text' => "Client Happiness First\nCreativity & Innovation\nFlawless Execution\nIntegrity & Transparency",
                'helpline_title' => "Have Questions?\nTalk to Us",
                'helpline_desc' => 'Speak with our event planners for dates, venues, and production support.',
                'helpline_btn_text' => 'Book Consultation',
                'helpline_btn_url' => '#contact',
                'team_badge' => 'Meet Our Team',
                'team_title' => 'The People Behind Evently',
                'team_subtitle' => 'Our team is made up of passionate planners who bring unforgettable events to life.',
                'contact_bullets_data' => [
                    ['title' => 'Quick Response', 'text' => 'We reply to all inquiries within 24 hours.'],
                    ['title' => 'Expert Support', 'text' => 'Our lead planners are here to help you 24/7.'],
                    ['title' => 'Plan Your Event', 'text' => 'Let us turn your vision into an extraordinary celebration.'],
                ],
                'impact_features_data' => [
                    ['title' => "Creative\nPlanning",     'icon' => 'fa-wand-magic-sparkles'],
                    ['title' => "Dedicated\nSupport",     'icon' => 'fa-users-gear'],
                    ['title' => "Customizable\nPackages", 'icon' => 'fa-box-open'],
                    ['title' => "Seamless\nExecution",    'icon' => 'fa-heart'],
                ],
                'why_eyebrow' => 'WHY CHOOSE EVENTLY',
                'why_script_text' => "Your Vision\nOur Passion",
                'why_title' => "More Than Events,\nWe Create Experiences",
                'why_desc' => 'We combine creativity, expertise, and passion to deliver events that leave a lasting impression.',
                'why_image' => 'assets/website_builder/Templates/Evently/why_evently.png',
                'why_bullets_data' => [
                    ['icon' => 'fa-bullseye', 'text' => 'Personalized Planning'],
                    ['icon' => 'fa-lightbulb', 'text' => 'Innovative Concepts'],
                    ['icon' => 'fa-handshake', 'text' => 'Trusted Network'],
                    ['icon' => 'fa-scale-balanced', 'text' => 'Stress-Free Execution'],
                ],
                'event_highlight_badge' => 'UPCOMING EVENT HIGHLIGHT',
                'event_highlight_title' => 'Global Business Summit 2024',
                'event_highlight_location' => 'New York, USA',
                'event_highlight_date' => '24 - 26 Nov 2024',
                'event_highlight_desc' => 'Join industry leaders, innovators, and thinkers for three days of inspiration, networking, and growth.',
                'event_highlight_btn_text' => 'Register Now',
                'event_highlight_btn_url' => '/contact',
                'event_highlight_image' => 'assets/website_builder/Templates/Evently/event_speaker_stage.png',
                'event_highlight_attendees' => '500+ Attendees Expected',
            ],
        ];

        return array_merge($shared, $byTheme[$templateType] ?? $byTheme['digital_agency']);
    }

    public static function applyEditableSectionDefaults(self $setting, string $templateType, bool $force = false): void
    {
        foreach (self::editableSectionDefaults($templateType) as $key => $val) {
            if ($force || is_null($setting->$key) || $setting->$key === '') {
                $setting->$key = $val;
            }
        }
    }

    public static function getRealEstateDefaults(): self
    {
        return self::getDemoDefaults('real_estate');
    }

    public static function resolveDummyInstance($templateType, $customerId = null): self
    {
        $templateType = strtolower(trim($templateType));
        if (in_array($templateType, ['interior', 'interiorcraft', 'interior_template', 'interior_agency'])) {
            return self::createInteriorDefaultInstance($customerId);
        } elseif (in_array($templateType, ['texigo', 'taxigo', 'texigo_agency', 'texigo_theme', 'taxi', 'tex'])) {
            return self::createTexigoDefaultInstance($customerId);
        } elseif (in_array($templateType, ['construction', 'buildcraft', 'construction_agency', 'construction_theme', 'build'])) {
            return self::createConstructionDefaultInstance($customerId);
        } elseif (in_array($templateType, ['evently', 'evently_theme', 'event', 'events'])) {
            return self::createEventlyDefaultInstance($customerId);
        } elseif (in_array($templateType, ['real_estate', 'realestate', 'real-estate', 'elitenest', 'real_estate_theme', 'real_estate_agency'])) {
            return self::createRealEstateDefaultInstance($customerId);
        } elseif (in_array($templateType, ['salon_spa', 'salon-spa', 'salonspa', 'salon', 'spa', 'glowstudio', 'salon_spa_theme'])) {
            return self::createSalonSpaDefaultInstance($customerId);
        } elseif (in_array($templateType, ['gym_fitness', 'gym-fitness', 'gymfitness', 'gym', 'fitness', 'fitzone', 'gym_fitness_theme'])) {
            return self::createGymFitnessDefaultInstance($customerId);
        } elseif (in_array($templateType, ['doctor_clinic', 'doctor-clinic', 'doctorclinic', 'doctor', 'clinic', 'medical', 'healthcare', 'careplus', 'doctor_clinic_theme'])) {
            return self::createDoctorClinicDefaultInstance($customerId);
        } elseif (in_array($templateType, ['finance', 'financia', 'finance_theme', 'financial', 'loan', 'loans'])) {
            return self::createFinanceDefaultInstance($customerId);
        }
        return self::createDefaultInstance($customerId);
    }

    public static function createRealEstateDefaultInstance($customerId = null): self
    {
        $setting = new self();
        $setting->customer_id = $customerId;
        $setting->template_type = 'real_estate';
        $setting->site_title = 'Elite Real Estate';
        $setting->email = 'hello@eliterealestate.com';
        $setting->phone = '+91 98765 43210';
        $setting->address = '123 Real Estate Ave, New York, NY';
        $setting->working_hours = 'Mon - Sat: 9:00 AM - 7:00 PM';
        $setting->hero_badge = 'Dream • Invest • Grow';
        $setting->hero_title = "Find Your\nPerfect Property";
        $setting->hero_subtitle = 'Premium Properties & Land for a Better Tomorrow';
        $setting->hero_image = 'assets/website_builder/Templates/Real_estate/herobanner_realestate.webp';
        $setting->primary_btn_text = 'Explore Properties';
        $setting->primary_btn_url = '#properties';
        $setting->secondary_btn_text = 'Watch Video';
        $setting->secondary_btn_url = '#watch-video';

        $setting->services_badge = 'Our Services';
        $setting->services_title = 'Comprehensive Real Estate Solutions';
        $setting->services_subtitle = 'From buying to investing, we are here to guide you at every step.';

        $setting->about_hero_title = 'About EliteNest Real Estate';
        $setting->about_hero_subtitle = 'Trusted by thousands of families and investors for transparent, high-value property & land acquisitions.';
        $setting->about_hero_image = 'assets/website_builder/Templates/Real_estate/hero_villa.jpg';
        $setting->story_title = 'Build. Invest. Grow with Confidence.';
        $setting->story_text = 'For over 15 years, EliteNest Real Estate has helped discerning buyers, families, and institutional investors discover luxury residences, high-yield apartments, and prime land parcels with full legal clarity and dedicated advisory.';
        $setting->mission_title = 'Our Mission';
        $setting->mission_text = 'Deliver verified residential properties and investment-grade land plots with complete pricing transparency and zero hidden fees.';
        $setting->vision_title = 'Our Vision';
        $setting->vision_text = 'To be the most trusted real estate partner connecting dreamers with enduring architectural value.';
        $setting->values_title = 'Our Core Values';
        $setting->values_text = 'Integrity, Legal Clarity, Client-First Advisory, and Long-Term Appreciation.';

        $setting->portfolio_badge = 'Exclusive Listings';
        $setting->portfolio_title = 'Properties & Land Portfolio';
        $setting->portfolio_subtitle = 'Explore handpicked luxury villas, urban apartments, family homes, and investment-ready land plots.';
        $setting->portfolio_hero_image = 'assets/website_builder/Templates/Real_estate/property_villa.jpg';

        $setting->why_eyebrow = 'Why Elite';
        $setting->why_script_text = 'Your Dream Our Priority';
        $setting->why_title = 'Why Choose Elite?';
        $setting->why_desc = 'Your trusted real estate partner for over 15 years.';
        $setting->why_bullets_data = [
            ['icon' => 'fa-shield-halved', 'title' => 'Trusted & Secure'],
            ['icon' => 'fa-handshake', 'title' => 'Transparent Process'],
            ['icon' => 'fa-gem', 'title' => 'Premium Properties'],
            ['icon' => 'fa-headset', 'title' => 'Dedicated Support'],
        ];

        $setting->testimonials_badge = 'Testimonials';
        $setting->testimonials_title = 'What Our Clients Say';
        $setting->testimonials_subtitle = 'Verified experiences from homeowners and land investors.';

        $setting->cta_banner_badge = 'Start Your Journey';
        $setting->cta_banner_title = 'Ready to Find Your Dream Home or Land?';
        $setting->cta_banner_subtitle = 'Get expert advice and the best deals in the market.';
        $setting->cta_banner_btn_text = 'Contact Us';
        $setting->cta_banner_btn_url = '#schedule-visit';

        $setting->contact_title = 'Connect With Our Property Advisors';
        $setting->contact_subtitle = 'Schedule a private tour or request a legal & valuation consultation for any property or land parcel.';
        $setting->footer_text = '© 2025 EliteNest Real Estate. All Rights Reserved.';

        $setting->stats_data = [
            ['number' => '15+', 'label' => 'Years of Experience', 'icon' => 'fa-award'],
            ['number' => '5,000+', 'label' => 'Happy Customers', 'icon' => 'fa-users'],
            ['number' => '8,500+', 'label' => 'Properties Sold', 'icon' => 'fa-city'],
            ['number' => '4.9/5', 'label' => 'Customer Rating', 'icon' => 'fa-star'],
        ];

        $setting->services_data = [
            ['title' => 'Property Buying & Selling', 'description' => 'Find your dream home with ease.', 'icon' => 'fa-house-chimney'],
            ['title' => 'Rental Services', 'description' => 'Get the best rental options.', 'icon' => 'fa-key'],
            ['title' => 'Land & Plot Sales', 'description' => 'Invest in prime land for a brighter future.', 'icon' => 'fa-map-location-dot'],
            ['title' => 'Investment Advisory', 'description' => 'Smart investment guidance.', 'icon' => 'fa-chart-line'],
            ['title' => 'Property Management', 'description' => 'Hassle-free management services.', 'icon' => 'fa-gear'],
            ['title' => 'Legal Assistance', 'description' => 'Complete legal support for peace of mind.', 'icon' => 'fa-scale-balanced'],
            ['title' => 'Home Loan & Valuation', 'description' => 'Fast bank tie-ups and certified property appraisals.', 'icon' => 'fa-landmark'],
            ['title' => 'NRI Property Desk', 'description' => 'Dedicated remote buying, leasing, and tax guidance.', 'icon' => 'fa-globe'],
            ['title' => 'Commercial Leasing', 'description' => 'Prime office floors, retail showrooms, and tech parks.', 'icon' => 'fa-building'],
        ];

        $setting->real_estate_data = [
            'hero_script_text' => 'Your Dream Our Priority',
            'video_url' => 'https://www.youtube.com/embed/ysz5S6PUM-U',
            'hero_slides' => [
                [
                    'badge' => 'Dream • Invest • Grow',
                    'title' => "Find Your\nPerfect Property",
                    'subtitle' => 'Premium Properties & Land for a Better Tomorrow',
                    'script_text' => 'Your Dream Our Priority',
                    'btn_text' => 'Explore Properties',
                    'btn_url' => '#properties',
                    'image' => 'assets/website_builder/Templates/Real_estate/herobanner_realestate.webp',
                ],
                [
                    'badge' => 'Luxury Living • Clear Title',
                    'title' => "Signature Villas &\nSkyline Homes",
                    'subtitle' => 'Handpicked residences with private pools, smart automation, and prime appreciation.',
                    'script_text' => 'Crafted For Luxury',
                    'btn_text' => 'View Residences',
                    'btn_url' => '#properties',
                    'image' => 'assets/website_builder/Templates/Real_estate/property_villa.jpg',
                ],
                [
                    'badge' => 'Prime Acreage • High ROI',
                    'title' => "Verified Land &\nInvestment Plots",
                    'subtitle' => 'RERA-approved residential and commercial plots along high-growth corridors.',
                    'script_text' => 'Build Your Legacy',
                    'btn_text' => 'Explore Land',
                    'btn_url' => '#land',
                    'image' => 'assets/website_builder/Templates/Real_estate/land_plot_2.jpg',
                ],
            ],
            'properties_title' => 'Featured Properties',
            'properties_subtitle' => 'Luxury homes, modern apartments and more...',
            'land_title' => 'Featured Land & Plots',
            'land_subtitle' => 'Prime land for your future projects...',
            'visit_card_title' => 'Schedule a Site Visit',
            'visit_card_subtitle' => 'Book a visit to explore your dream property.',
            'properties' => [
                [
                    'title' => 'Luxury Villa with Pool',
                    'location' => 'Beverly Hills, CA',
                    'price' => '₹2,50,00,000',
                    'badge' => 'For Sale',
                    'beds' => '5 Beds',
                    'baths' => '4 Baths',
                    'sqft' => '4,500 sqft',
                    'rooms_count' => '5',
                    'category' => 'Villa',
                    'possession' => 'Ready to Move',
                    'facing' => 'East Facing',
                    'parking' => '3 Covered Car Parks',
                    'amenities' => 'Infinity Swimming Pool, Smart Home Automation, Private Landscaped Lawn, Modular Chef Kitchen, 24/7 Gated Security, Home Theater',
                    'description' => 'An architectural masterpiece featuring floor-to-ceiling glass facades, a heated infinity pool, Italian marble flooring, and expansive indoor-outdoor entertaining decks in a prestigious gated enclave.',
                    'image' => 'assets/website_builder/Templates/Real_estate/property_villa.jpg',
                    'gallery' => 'assets/website_builder/Templates/Real_estate/prop_interior_1.webp, assets/website_builder/Templates/Real_estate/hero_villa.jpg, assets/website_builder/Templates/Real_estate/property_home.jpg, assets/website_builder/Templates/Real_estate/property_apartment.jpg, https://images.unsplash.com/photo-1600585154340-be6161a56a0c?q=80&w=900&auto=format&fit=crop',
                ],
                [
                    'title' => 'Modern Apartment',
                    'location' => 'New York, NY',
                    'price' => '₹85,00,000',
                    'badge' => 'For Sale',
                    'beds' => '3 Beds',
                    'baths' => '2 Baths',
                    'sqft' => '1,800 sqft',
                    'rooms_count' => '3',
                    'category' => 'Apartment',
                    'possession' => 'Ready to Move',
                    'facing' => 'North-East Facing',
                    'parking' => '2 Covered Car Parks',
                    'amenities' => 'Rooftop Sky Lounge, Fitness Studio, Concierge Desk, High-Speed Elevators, Video Door Security, Clubhouse',
                    'description' => 'Sunlit corner apartment featuring wrap-around glass balconies, acoustic double-glazed windows, custom millwork, and direct access to rooftop wellness amenities.',
                    'image' => 'assets/website_builder/Templates/Real_estate/property_apartment.jpg',
                    'gallery' => 'assets/website_builder/Templates/Real_estate/prop_interior_1.webp, assets/website_builder/Templates/Real_estate/property_villa.jpg, assets/website_builder/Templates/Real_estate/property_home.jpg, https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?q=80&w=900&auto=format&fit=crop, https://images.unsplash.com/photo-1600566753376-12c8ab7fb75b?q=80&w=900&auto=format&fit=crop',
                ],
                [
                    'title' => 'Elegant Family Home',
                    'location' => 'Austin, TX',
                    'price' => '₹35,000/mo',
                    'badge' => 'For Rent',
                    'beds' => '4 Beds',
                    'baths' => '3 Baths',
                    'sqft' => '2,800 sqft',
                    'rooms_count' => '4',
                    'category' => 'Family Home',
                    'possession' => 'Immediate Availability',
                    'facing' => 'North Facing',
                    'parking' => '2 Garage Spaces',
                    'amenities' => 'Private Front Lawn, Family Study Room, Solar Water Heating, Pet-Friendly Backyard, Near Top Schools',
                    'description' => 'Warm contemporary two-story family residence set on a quiet tree-lined avenue with an open-concept kitchen, sunlit living room, and landscaped backyard patio.',
                    'image' => 'assets/website_builder/Templates/Real_estate/property_home.jpg',
                    'gallery' => 'assets/website_builder/Templates/Real_estate/prop_interior_1.webp, assets/website_builder/Templates/Real_estate/property_villa.jpg, assets/website_builder/Templates/Real_estate/property_apartment.jpg, https://images.unsplash.com/photo-1600585154340-be6161a56a0c?q=80&w=900&auto=format&fit=crop, https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?q=80&w=900&auto=format&fit=crop',
                ],
                [
                    'title' => 'Skyline Glass Residence',
                    'location' => 'Miami, FL',
                    'price' => '₹1,95,00,000',
                    'badge' => 'For Sale',
                    'beds' => '4 Beds',
                    'baths' => '4 Baths',
                    'sqft' => '3,600 sqft',
                    'rooms_count' => '4',
                    'category' => 'Luxury Home',
                    'possession' => 'Ready to Move',
                    'facing' => 'East Facing',
                    'parking' => '2 Covered Car Parks',
                    'amenities' => 'Resort Pool Deck, Smart Lighting, Private Bar Lounge, Backup Power, 24/7 CCTV',
                    'description' => 'Designed for effortless luxury, this glass-and-steel residence blends waterfront serenity with contemporary architectural lines and bespoke interior finishes.',
                    'image' => 'assets/website_builder/Templates/Real_estate/hero_villa.jpg',
                    'gallery' => 'assets/website_builder/Templates/Real_estate/prop_interior_1.webp, assets/website_builder/Templates/Real_estate/property_villa.jpg, assets/website_builder/Templates/Real_estate/property_apartment.jpg, assets/website_builder/Templates/Real_estate/property_home.jpg, https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?q=80&w=900&auto=format&fit=crop',
                ],
                [
                    'title' => 'Oceanfront Penthouse',
                    'location' => 'San Diego, CA',
                    'price' => '₹3,10,00,000',
                    'badge' => 'For Sale',
                    'beds' => '5 Beds',
                    'baths' => '5 Baths',
                    'sqft' => '4,200 sqft',
                    'rooms_count' => '5',
                    'category' => 'Penthouse',
                    'possession' => 'Ready to Move',
                    'facing' => 'West Facing',
                    'parking' => '3 Reserved Bays',
                    'amenities' => 'Private Lift Lobby, Wrap-Around Terrace, Jacuzzi, Wine Cellar, Valet Parking',
                    'description' => 'Commanding panoramic skyline and coastal views from the top floor, complete with a private sky terrace, designer kitchen, and dedicated elevator access.',
                    'image' => 'assets/website_builder/Templates/Real_estate/property_apartment.jpg',
                    'gallery' => 'assets/website_builder/Templates/Real_estate/prop_interior_1.webp, assets/website_builder/Templates/Real_estate/hero_villa.jpg, assets/website_builder/Templates/Real_estate/property_villa.jpg, assets/website_builder/Templates/Real_estate/property_home.jpg, https://images.unsplash.com/photo-1600585154340-be6161a56a0c?q=80&w=900&auto=format&fit=crop',
                ],
                [
                    'title' => 'Sunset Ridge Manor',
                    'location' => 'Scottsdale, AZ',
                    'price' => '₹1,68,00,000',
                    'badge' => 'For Sale',
                    'beds' => '4 Beds',
                    'baths' => '3 Baths',
                    'sqft' => '3,100 sqft',
                    'rooms_count' => '4',
                    'category' => 'Villa',
                    'possession' => 'Ready to Move',
                    'facing' => 'South-East Facing',
                    'parking' => '2 Covered Car Parks',
                    'amenities' => 'Heated Courtyard Pool, Outdoor BBQ Lounge, Smart Climate Control, EV Charging',
                    'description' => 'An inviting desert-modern manor crafted with natural stone, warm timber accents, and seamless indoor-outdoor living spaces.',
                    'image' => 'assets/website_builder/Templates/Real_estate/property_villa.jpg',
                    'gallery' => 'assets/website_builder/Templates/Real_estate/prop_interior_1.webp, assets/website_builder/Templates/Real_estate/property_home.jpg, assets/website_builder/Templates/Real_estate/hero_villa.jpg, assets/website_builder/Templates/Real_estate/property_apartment.jpg, https://images.unsplash.com/photo-1600566753376-12c8ab7fb75b?q=80&w=900&auto=format&fit=crop',
                ],
            ],
            'lands' => [
                [
                    'title' => 'Residential Land Plot',
                    'location' => 'Green Valley, TX',
                    'price' => '₹45,00,000',
                    'badge' => 'For Sale',
                    'area' => '2 Acres',
                    'category' => 'Residential Land',
                    'zoning' => 'Residential / NA Approved',
                    'dimensions' => '180 x 484 ft',
                    'road_width' => '60 ft Blacktop Road',
                    'amenities' => '100% Clear Title, RERA Approved, Underground Electricity, Municipal Water Line, Gated Perimeter',
                    'description' => 'Prime corner residential land parcel with clear marketable title, immediate registration, and direct 60-foot paved road frontage inside a fast-appreciating residential corridor.',
                    'image' => 'assets/website_builder/Templates/Real_estate/land_plot_1.jpg',
                    'gallery' => 'assets/website_builder/Templates/Real_estate/land_plot_2.jpg, assets/website_builder/Templates/Real_estate/land_plot_3.webp, assets/website_builder/Templates/Real_estate/land_plot_4.webp, assets/website_builder/Templates/Real_estate/land_plot_5.webp, https://images.unsplash.com/photo-1500382017468-9049fed747ef?q=80&w=900&auto=format&fit=crop',
                ],
                [
                    'title' => 'Investment Land',
                    'location' => 'Kensington, TX',
                    'price' => '₹75,00,000',
                    'badge' => 'For Sale',
                    'area' => '5 Acres',
                    'category' => 'Commercial Land',
                    'zoning' => 'Mixed-Use / Commercial',
                    'dimensions' => '330 x 660 ft',
                    'road_width' => '80 ft Highway Frontage',
                    'amenities' => 'Highway Touch, High Appreciation Zone, 3-Phase Power Available, Ready Boundary Demarcation',
                    'description' => 'Expansive 5-acre investment-grade land tract positioned directly along the upcoming commercial growth belt, ideal for plotted development, warehousing, or long-term capital appreciation.',
                    'image' => 'assets/website_builder/Templates/Real_estate/land_plot_2.jpg',
                    'gallery' => 'assets/website_builder/Templates/Real_estate/land_plot_1.jpg, assets/website_builder/Templates/Real_estate/land_plot_3.webp, assets/website_builder/Templates/Real_estate/land_plot_4.webp, assets/website_builder/Templates/Real_estate/land_plot_5.webp, https://images.unsplash.com/photo-1500382017468-9049fed747ef?q=80&w=900&auto=format&fit=crop',
                ],
                [
                    'title' => 'Prime Highway Acreage',
                    'location' => 'Dallas, TX',
                    'price' => '₹1,10,00,000',
                    'badge' => 'For Sale',
                    'area' => '4.5 Acres',
                    'category' => 'Investment Land',
                    'zoning' => 'Commercial / Industrial',
                    'dimensions' => '300 x 653 ft',
                    'road_width' => '100 ft Express Corridor',
                    'amenities' => 'Clear Encumbrance Certificate, Levelled Terrain, Dual Road Access',
                    'description' => 'Strategic highway-facing acreage offering unmatched visibility and connectivity for commercial hubs or institutional projects.',
                    'image' => 'assets/website_builder/Templates/Real_estate/land_plot_4.webp',
                    'gallery' => 'assets/website_builder/Templates/Real_estate/land_plot_1.jpg, assets/website_builder/Templates/Real_estate/land_plot_2.jpg, assets/website_builder/Templates/Real_estate/land_plot_3.webp, assets/website_builder/Templates/Real_estate/land_plot_5.webp, https://images.unsplash.com/photo-1500382017468-9049fed747ef?q=80&w=900&auto=format&fit=crop',
                ],
                [
                    'title' => 'Lakeside Villa Plot',
                    'location' => 'Lakeway, TX',
                    'price' => '₹62,00,000',
                    'badge' => 'For Sale',
                    'area' => '3 Acres',
                    'category' => 'Residential Land',
                    'zoning' => 'Residential Villa Zone',
                    'dimensions' => '220 x 594 ft',
                    'road_width' => '40 ft Avenue Road',
                    'amenities' => 'Scenic Lake Views, Avenue Plantation, Clubhouse Access, 24/7 Security',
                    'description' => 'Serene lakeside residential plot ideal for building a bespoke luxury farmhouse or weekend retreat.',
                    'image' => 'assets/website_builder/Templates/Real_estate/land_plot_3.webp',
                    'gallery' => 'assets/website_builder/Templates/Real_estate/land_plot_1.jpg, assets/website_builder/Templates/Real_estate/land_plot_2.jpg, assets/website_builder/Templates/Real_estate/land_plot_4.webp, assets/website_builder/Templates/Real_estate/land_plot_5.webp, https://images.unsplash.com/photo-1500382017468-9049fed747ef?q=80&w=900&auto=format&fit=crop',
                ],
                [
                    'title' => 'Commercial Tech Park Plot',
                    'location' => 'Plano, TX',
                    'price' => '₹1,45,00,000',
                    'badge' => 'For Sale',
                    'area' => '6 Acres',
                    'category' => 'Commercial Land',
                    'zoning' => 'IT / Commercial Zone',
                    'dimensions' => '400 x 653 ft',
                    'road_width' => '80 ft Main Boulevard',
                    'amenities' => 'Fiber Optic Ready, High FSI Potential, Clear Legal Due Diligence',
                    'description' => 'High-FSI commercial plot situated in a thriving business district with strong rental and resale potential.',
                    'image' => 'assets/website_builder/Templates/Real_estate/land_plot_5.webp',
                    'gallery' => 'assets/website_builder/Templates/Real_estate/land_plot_1.jpg, assets/website_builder/Templates/Real_estate/land_plot_2.jpg, assets/website_builder/Templates/Real_estate/land_plot_3.webp, assets/website_builder/Templates/Real_estate/land_plot_4.webp, https://images.unsplash.com/photo-1500382017468-9049fed747ef?q=80&w=900&auto=format&fit=crop',
                ],
                [
                    'title' => 'Greenfield Farm Estate',
                    'location' => 'Round Rock, TX',
                    'price' => '₹89,00,000',
                    'badge' => 'For Sale',
                    'area' => '8 Acres',
                    'category' => 'Investment Land',
                    'zoning' => 'Agricultural / Farmhouse',
                    'dimensions' => '440 x 792 ft',
                    'road_width' => '40 ft Paved Road',
                    'amenities' => 'Fertile Soil, Borewell Water Supply, Fenced Boundary, Solar Ready',
                    'description' => 'Lush 8-acre greenfield estate with natural water table and ready road access for eco-living or farm retreats.',
                    'image' => 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?q=80&w=900&auto=format&fit=crop',
                    'gallery' => 'assets/website_builder/Templates/Real_estate/land_plot_1.jpg, assets/website_builder/Templates/Real_estate/land_plot_2.jpg, assets/website_builder/Templates/Real_estate/land_plot_3.webp, assets/website_builder/Templates/Real_estate/land_plot_4.webp, assets/website_builder/Templates/Real_estate/land_plot_5.webp',
                ],
            ],
        ];

        $setting->portfolio_data = [
            ['title' => 'Luxury Villa with Pool', 'category' => 'Properties', 'description' => 'Beverly Hills, CA • ₹2,50,00,000 • 5 Beds, 4 Baths, 4,500 sqft', 'image' => 'assets/website_builder/Templates/Real_estate/property_villa.jpg'],
            ['title' => 'Modern Apartment', 'category' => 'Properties', 'description' => 'New York, NY • ₹85,00,000 • 3 Beds, 2 Baths, 1,800 sqft', 'image' => 'assets/website_builder/Templates/Real_estate/property_apartment.jpg'],
            ['title' => 'Elegant Family Home', 'category' => 'Rentals', 'description' => 'Austin, TX • ₹35,000/mo • 4 Beds, 3 Baths, 2,800 sqft', 'image' => 'assets/website_builder/Templates/Real_estate/property_home.jpg'],
            ['title' => 'Residential Land Plot', 'category' => 'Land & Plots', 'description' => 'Green Valley, TX • ₹45,00,000 • 2 Acres Clear Title', 'image' => 'assets/website_builder/Templates/Real_estate/land_plot_1.jpg'],
            ['title' => 'Investment Land', 'category' => 'Land & Plots', 'description' => 'Kensington, TX • ₹75,00,000 • 5 Acres Highway Frontage', 'image' => 'assets/website_builder/Templates/Real_estate/land_plot_2.jpg'],
        ];

        $setting->testimonials_data = [
            [
                'name' => 'Priya Sharma',
                'role' => 'Homeowner',
                'text' => 'EliteNest made my home buying journey so easy and stress-free. Highly recommended!',
                'rating' => 5,
                'avatar' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=200&auto=format&fit=crop',
            ],
            [
                'name' => 'Rahul Mehta',
                'role' => 'Property Investor',
                'text' => 'Excellent service and great support throughout the process.',
                'rating' => 5,
                'avatar' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?w=200&auto=format&fit=crop',
            ],
            [
                'name' => 'Sneha Kapoor',
                'role' => 'Villa Buyer',
                'text' => 'Professional, reliable and trustworthy. I found my dream home!',
                'rating' => 5,
                'avatar' => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?w=200&auto=format&fit=crop',
            ],
            [
                'name' => 'Vikram Nair',
                'role' => 'Land Investor',
                'text' => 'Clear title verification and transparent pricing gave us total confidence in our highway plot purchase.',
                'rating' => 5,
                'avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=200&auto=format&fit=crop',
            ],
            [
                'name' => 'Anjali Deshmukh',
                'role' => 'Penthouse Owner',
                'text' => 'Their chauffeur site visits and bank loan coordination made closing effortless from start to finish.',
                'rating' => 5,
                'avatar' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=200&auto=format&fit=crop',
            ],
            [
                'name' => 'Rohan Malhotra',
                'role' => 'Commercial Buyer',
                'text' => 'Found a prime commercial tech park plot with strong rental yield projections in just two weeks.',
                'rating' => 5,
                'avatar' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=200&auto=format&fit=crop',
            ],
        ];

        $setting->blogs_data = [
            [
                'id' => 1,
                'title' => 'Top 5 Growth Corridors for Residential Land Investment in 2025',
                'category' => 'Investment Guide',
                'date' => 'May 12, 2025',
                'author' => 'EliteNest Research Team',
                'image' => 'assets/website_builder/Templates/Real_estate/land_plot_1.jpg',
                'excerpt' => 'Discover how infrastructure expansion and clear-title zoning drive superior appreciation for residential land buyers.',
                'content' => 'Selecting high-appreciation land starts with verifying highway connectivity, municipal zoning approvals, and upcoming commercial hubs. Our legal & advisory teams perform 30-point title checks on every plot listed at EliteNest.',
            ],
            [
                'id' => 2,
                'title' => 'Luxury Villa Checklist: Features That Hold Long-Term Resale Value',
                'category' => 'Luxury Homes',
                'date' => 'May 05, 2025',
                'author' => 'Vikram Nair',
                'image' => 'assets/website_builder/Templates/Real_estate/property_villa.jpg',
                'excerpt' => 'From natural daylighting and smart home automation to resort-style outdoor pools, see what top buyers prioritize.',
                'content' => 'Modern luxury buyers look beyond square footage toward indoor-outdoor flow, energy efficiency, and neighborhood privacy. Learn how EliteNest curates architectural residences built for enduring value.',
            ],
            [
                'id' => 3,
                'title' => 'Understanding Legal Title Verification Before Booking a Plot',
                'category' => 'Legal Advisory',
                'date' => 'April 26, 2025',
                'author' => 'Legal Desk',
                'image' => 'assets/website_builder/Templates/Real_estate/property_apartment.jpg',
                'excerpt' => 'A step-by-step overview of encumbrance checks, land conversion certificates, and transparent escrow closing.',
                'content' => 'Transparent documentation protects your capital. At EliteNest Real Estate, every property and land parcel undergoes independent legal due diligence before ever reaching our featured showcase.',
            ],
            [
                'id' => 4,
                'title' => 'Smart Home Features That Boost Rental Yields in 2025',
                'category' => 'Rental Insights',
                'date' => 'April 18, 2025',
                'author' => 'Priya Sharma',
                'image' => 'assets/website_builder/Templates/Real_estate/property_home.jpg',
                'excerpt' => 'Keyless entry, solar backup, and fiber-ready workspaces attract long-term premium tenants.',
                'content' => 'Upgrading rental properties with energy-efficient appliances and smart security locks reduces vacancy rates and increases monthly yield.',
            ],
            [
                'id' => 5,
                'title' => 'Why Highway-Frontage Commercial Plots Outperform Urban Retail',
                'category' => 'Commercial Land',
                'date' => 'April 10, 2025',
                'author' => 'Rahul Mehta',
                'image' => 'assets/website_builder/Templates/Real_estate/land_plot_3.webp',
                'excerpt' => 'High visibility, flexible zoning, and logistics connectivity drive strong capital appreciation.',
                'content' => 'Commercial tech parks and highway-frontage acreage continue to attract institutional tenants and retail flagship developments.',
            ],
            [
                'id' => 6,
                'title' => 'Designing Eco-Friendly Farm Estates for Weekend Retreats',
                'category' => 'Lifestyle Estates',
                'date' => 'April 02, 2025',
                'author' => 'Sneha Kapoor',
                'image' => 'assets/website_builder/Templates/Real_estate/land_plot_5.webp',
                'excerpt' => 'Rainwater harvesting, organic orchards, and off-grid solar villas in serene greenbelts.',
                'content' => 'Gated farm estates offer families peaceful weekend sanctuaries while preserving long-term agricultural and land value.',
            ],
        ];

        $setting->social_links = [
            'facebook' => 'https://facebook.com',
            'instagram' => 'https://instagram.com',
            'linkedin' => 'https://linkedin.com',
            'youtube' => 'https://youtube.com',
        ];

        $setting->enable_call_btn = true;
        $setting->call_phone_number = '+91 98765 43210';
        $setting->enable_whatsapp_btn = true;
        $setting->whatsapp_number = '+919876543210';

        return $setting;
    }

    public static function createSalonSpaDefaultInstance($customerId = null): self
    {
        $setting = new self();
        $setting->customer_id = $customerId;
        $setting->template_type = 'salon_spa';
        $setting->site_title = 'GlowStudio';
        $setting->email = 'hello@glowstudio.com';
        $setting->phone = '+91 98765 43210';
        $setting->address = '123 Beauty Lane, New York, NY';
        $setting->logo_type = 'text';
        $setting->hero_badge = 'Look Beautiful. Feel Relaxed. Say "I Do" in Style.';
        $setting->hero_title = "Salon, Spa &\nBridal Studio";
        $setting->hero_subtitle = 'Your Complete Beauty & Wellness Destination';
        $setting->hero_image = 'assets/website_builder/Templates/Salon_spa/Elegant Bridal Portrait with Plum Bokeh Space.png';
        $setting->primary_btn_text = 'Book Appointment';
        $setting->primary_btn_url = '#book-appointment';
        $setting->secondary_btn_text = 'Explore Services';
        $setting->secondary_btn_url = '#services';
        $setting->about_hero_image = 'assets/website_builder/Templates/Salon_spa/Luxurious Glow Studio Salon Interior.png';
        $setting->about_hero_title = 'Where Beauty Meets Confidence';
        $setting->about_hero_subtitle = 'At GlowStudio, we believe beauty is more than just appearance — it is confidence, self-care and happiness.';
        $setting->story_title = 'Where Beauty Meets Confidence';
        $setting->story_text = 'At GlowStudio, we believe beauty is more than just appearance — it\'s confidence, self-care and happiness. Our expert team is dedicated to providing world-class salon, spa and bridal services in a relaxing and luxurious environment.';
        $setting->services_badge = 'OUR SERVICES';
        $setting->services_title = 'Our Services';
        $setting->services_subtitle = 'Indulge in a world of beauty, relaxation and elegance';
        $setting->portfolio_badge = 'OUR GALLERY';
        $setting->portfolio_title = 'Moments of Beauty';
        $setting->portfolio_subtitle = 'Real transformations, bridal artistry, and serene spa moments.';
        $setting->contact_title = 'Book Your Appointment';
        $setting->contact_subtitle = 'Reserve your personalized beauty, spa, or bridal consultation today.';
        $setting->footer_text = '© ' . date('Y') . ' GlowStudio. All Rights Reserved.';

        $setting->stats_data = [
            ['number' => '50,000+', 'label' => 'Happy Clients', 'icon' => 'fa-crown'],
            ['number' => '10+', 'label' => 'Years of Excellence', 'icon' => 'fa-award'],
            ['number' => '45+', 'label' => 'Beauty Experts', 'icon' => 'fa-sparkles'],
            ['number' => '4.9/5', 'label' => 'Client Rating', 'icon' => 'fa-star'],
        ];

        $setting->services_data = [
            ['title' => 'Hair Services', 'description' => 'Cut, Color, Style', 'icon' => 'fa-scissors', 'image' => 'assets/website_builder/Templates/Salon_spa/svc_hair.jpg'],
            ['title' => 'Skin Care', 'description' => 'Glow Naturally', 'icon' => 'fa-spa', 'image' => 'assets/website_builder/Templates/Salon_spa/svc_skin.jpg'],
            ['title' => 'Spa Therapy', 'description' => 'Relax & Rejuvenate', 'icon' => 'fa-leaf', 'image' => 'assets/website_builder/Templates/Salon_spa/svc_spa.jpg'],
            ['title' => 'Bridal Makeup', 'description' => 'Your Dream Look', 'icon' => 'fa-crown', 'image' => 'assets/website_builder/Templates/Salon_spa/svc_bridal.jpg'],
            ['title' => 'Nail Services', 'description' => 'Manicure & Pedicure', 'icon' => 'fa-wand-magic-sparkles', 'image' => 'assets/website_builder/Templates/Salon_spa/svc_nails.jpg'],
            ['title' => 'Body Care', 'description' => 'Slim & Tone', 'icon' => 'fa-heart', 'image' => 'assets/website_builder/Templates/Salon_spa/svc_body.jpg'],
        ];

        $setting->salon_spa_data = [
            'logo_tagline' => 'Salon • Spa • Bridal Studio',
            'trusted_badge_count' => '50,000+',
            'trusted_badge_label' => 'Happy Clients',
            'hero_highlights' => [
                ['icon' => 'fa-gem', 'title' => 'Premium', 'subtitle' => 'Services'],
                ['icon' => 'fa-spa', 'title' => 'Expert', 'subtitle' => 'Professionals'],
                ['icon' => 'fa-heart', 'title' => 'Personalized', 'subtitle' => 'Care'],
                ['icon' => 'fa-crown', 'title' => 'Luxury', 'subtitle' => 'Experience'],
            ],
            'hero_slides' => [
                [
                    'badge' => 'Look Beautiful. Feel Relaxed. Say "I Do" in Style.',
                    'title' => "Salon, Spa &\nBridal Studio",
                    'subtitle' => 'Your Complete Beauty & Wellness Destination',
                    'btn_text' => 'Book Appointment',
                    'btn_url' => '#book-appointment',
                    'image' => 'assets/website_builder/Templates/Salon_spa/Elegant Bridal Portrait with Plum Bokeh Space.png',
                ],
                [
                    'badge' => 'Radiant Bridal Artistry & Luxury Wellness',
                    'title' => "Timeless Beauty &\nBridal Elegance",
                    'subtitle' => 'Bespoke Makeup, Hair Styling & Rejuvenating Spa Rituals',
                    'btn_text' => 'Book Appointment',
                    'btn_url' => '#book-appointment',
                    'image' => 'assets/website_builder/Templates/Salon_spa/Bridal Makeup in Mauve Elegance.png',
                ],
            ],
            'services' => [
                ['title' => 'Hair Services', 'subtitle' => 'Cut, Color, Style', 'description' => 'Precision haircuts, balayage, keratin smoothing, and signature blowouts tailored to your hair texture.', 'price' => '₹799', 'duration' => '45 mins', 'image' => 'assets/website_builder/Templates/Salon_spa/svc_hair.jpg'],
                ['title' => 'Skin Care', 'subtitle' => 'Glow Naturally', 'description' => 'Hydra-facials, anti-aging rituals, and botanical brightening treatments for luminous skin.', 'price' => '₹1,499', 'duration' => '60 mins', 'image' => 'assets/website_builder/Templates/Salon_spa/svc_skin.jpg'],
                ['title' => 'Spa Therapy', 'subtitle' => 'Relax & Rejuvenate', 'description' => 'Aromatherapy, Swedish & deep-tissue massages, and hot stone rituals to melt away stress.', 'price' => '₹1,999', 'duration' => '75 mins', 'image' => 'assets/website_builder/Templates/Salon_spa/svc_spa.jpg'],
                ['title' => 'Bridal Makeup', 'subtitle' => 'Your Dream Look', 'description' => 'HD & airbrush bridal artistry, saree/dupatta draping, and pre-bridal radiance programs.', 'price' => '₹14,999', 'duration' => '3 hrs', 'image' => 'assets/website_builder/Templates/Salon_spa/svc_bridal.jpg'],
                ['title' => 'Nail Services', 'subtitle' => 'Manicure & Pedicure', 'description' => 'Luxury spa manicure, gel extensions, French tips, and soothing foot reflexology.', 'price' => '₹899', 'duration' => '50 mins', 'image' => 'assets/website_builder/Templates/Salon_spa/svc_nails.jpg'],
                ['title' => 'Body Care', 'subtitle' => 'Slim & Tone', 'description' => 'Body polishing, organic scrubs, detox wraps, and toning wellness therapies.', 'price' => '₹1,799', 'duration' => '60 mins', 'image' => 'assets/website_builder/Templates/Salon_spa/svc_body.jpg'],
                ['title' => 'Aromatherapy', 'subtitle' => 'Essential Oil Ritual', 'description' => 'Warm candlelit aromatherapy massage using pure botanical oils for deep relaxation.', 'price' => '₹2,299', 'duration' => '75 mins', 'image' => 'assets/website_builder/Templates/Salon_spa/svc_aromatherapy.webp'],
                ['title' => 'Keratin Hair Spa', 'subtitle' => 'Silky Smooth Shine', 'description' => 'Frizz-control keratin infusion and nourishing hair spa for mirror-like gloss.', 'price' => '₹3,499', 'duration' => '90 mins', 'image' => 'assets/website_builder/Templates/Salon_spa/svc_keratin.webp'],
                ['title' => '24K Gold Facial', 'subtitle' => 'Luxury Radiance', 'description' => 'Botanical 24K gold radiance mask that firms, brightens, and rejuvenates dull skin.', 'price' => '₹2,799', 'duration' => '60 mins', 'image' => 'assets/website_builder/Templates/Salon_spa/svc_gold_facial.webp'],
            ],
            'packages_title' => 'Our Exclusive Packages',
            'packages_subtitle' => 'Pamper yourself with our curated beauty & wellness packages',
            'packages' => [
                ['title' => 'Salon Glow Package', 'subtitle' => 'Haircut + Hair Spa + Blow Dry', 'price' => '₹2,499', 'old_price' => '₹3,500', 'badge' => 'Popular', 'image' => 'assets/website_builder/Templates/Salon_spa/svc_hair.jpg'],
                ['title' => 'Spa Bliss Package', 'subtitle' => 'Full Body Massage + Facial', 'price' => '₹3,999', 'old_price' => '₹5,500', 'badge' => 'Best Seller', 'image' => 'assets/website_builder/Templates/Salon_spa/pkg_spa_massage.jpg'],
                ['title' => 'Bridal Elegance Package', 'subtitle' => 'Bridal Makeup + Hair + Nail', 'price' => '₹15,999', 'old_price' => '₹20,000', 'badge' => 'Bridal Special', 'image' => 'assets/website_builder/Templates/Salon_spa/svc_bridal.jpg'],
                ['title' => 'Couple Spa Retreat', 'subtitle' => 'Aromatherapy + Private Suite', 'price' => '₹6,499', 'old_price' => '₹8,500', 'badge' => 'Couple Special', 'image' => 'assets/website_builder/Templates/Salon_spa/pkg_couple_spa.webp'],
                ['title' => 'Gold Radiance Package', 'subtitle' => '24K Gold Facial + Manicure', 'price' => '₹3,299', 'old_price' => '₹4,400', 'badge' => 'Glow Deal', 'image' => 'assets/website_builder/Templates/Salon_spa/svc_gold_facial.webp'],
                ['title' => 'Keratin Luxe Package', 'subtitle' => 'Keratin Smoothing + Haircut', 'price' => '₹4,499', 'old_price' => '₹6,000', 'badge' => 'Trending', 'image' => 'assets/website_builder/Templates/Salon_spa/svc_keratin.webp'],
            ],
            'about_badge' => 'ABOUT GLOWSTUDIO',
            'about_title' => 'Where Beauty Meets Confidence',
            'about_desc' => 'At GlowStudio, we believe beauty is more than just appearance — it\'s confidence, self-care and happiness. Our expert team is dedicated to providing world-class salon, spa and bridal services in a relaxing and luxurious environment.',
            'about_years' => '10+',
            'about_years_label' => 'Years of Excellence',
            'about_script_text' => 'Unleash Your Inner Glow',
            'about_image' => 'assets/website_builder/Templates/Salon_spa/Luxurious Glow Studio Salon Interior.png',
            'about_bullets' => [
                'Professional & Experienced Team',
                'Premium Products',
                'Personalized Care',
            ],
            'gallery_badge' => 'OUR GALLERY',
            'gallery_title' => 'Moments of Beauty',
            'gallery' => [
                ['title' => 'Bridal Hair Artistry', 'category' => 'Bridal', 'image' => 'assets/website_builder/Templates/Salon_spa/gallery_hairstyle.jpg'],
                ['title' => 'Radiant Facial Glow', 'category' => 'Skin Care', 'image' => 'assets/website_builder/Templates/Salon_spa/svc_skin.jpg'],
                ['title' => 'Royal Bridal Mehndi', 'category' => 'Bridal', 'image' => 'assets/website_builder/Templates/Salon_spa/gallery_henna.jpg'],
                ['title' => 'Signature Bridal Look', 'category' => 'Bridal', 'image' => 'assets/website_builder/Templates/Salon_spa/svc_bridal.jpg'],
                ['title' => 'Serene Spa Ritual', 'category' => 'Spa & Wellness', 'image' => 'assets/website_builder/Templates/Salon_spa/pkg_spa_massage.jpg'],
                ['title' => 'Luxury Gel Manicure', 'category' => 'Nail Studio', 'image' => 'assets/website_builder/Templates/Salon_spa/svc_nails.jpg'],
                ['title' => 'Aromatherapy Candle Ritual', 'category' => 'Spa & Wellness', 'image' => 'assets/website_builder/Templates/Salon_spa/svc_aromatherapy.webp'],
                ['title' => 'Couple Spa Suite', 'category' => 'Spa & Wellness', 'image' => 'assets/website_builder/Templates/Salon_spa/pkg_couple_spa.webp'],
                ['title' => 'Glossy Keratin Finish', 'category' => 'Hair & Styling', 'image' => 'assets/website_builder/Templates/Salon_spa/svc_keratin.webp'],
            ],
            'newsletter_title' => 'Get Exclusive Offers & Beauty Tips!',
            'newsletter_subtitle' => 'Subscribe to our newsletter for special discounts.',
            'newsletter_btn_text' => 'Subscribe',
        ];

        $setting->testimonials_data = [
            ['name' => 'Priya Sharma', 'role' => 'Bridal Client', 'rating' => 5, 'quote' => 'An amazing experience! The staff is so professional and the results are stunning. Highly recommended!', 'comment' => 'An amazing experience! The staff is so professional and the results are stunning. Highly recommended!', 'avatar' => 'assets/website_builder/Templates/Salon_spa/svc_hair.jpg', 'image' => 'assets/website_builder/Templates/Salon_spa/svc_hair.jpg'],
            ['name' => 'Neha Kapoor', 'role' => 'Bridal Client', 'rating' => 5, 'quote' => 'The bridal makeup was absolutely perfect. I felt like a queen on my special day!', 'comment' => 'The bridal makeup was absolutely perfect. I felt like a queen on my special day!', 'avatar' => 'assets/website_builder/Templates/Salon_spa/svc_bridal.jpg', 'image' => 'assets/website_builder/Templates/Salon_spa/svc_bridal.jpg'],
            ['name' => 'Sneha Reddy', 'role' => 'Spa Member', 'rating' => 5, 'quote' => 'Best salon and spa in town. Relaxing ambience and excellent service!', 'comment' => 'Best salon and spa in town. Relaxing ambience and excellent service!', 'avatar' => 'assets/website_builder/Templates/Salon_spa/svc_skin.jpg', 'image' => 'assets/website_builder/Templates/Salon_spa/svc_skin.jpg'],
            ['name' => 'Aarti Verma', 'role' => 'Keratin Client', 'rating' => 5, 'quote' => 'My hair has never looked silkier! The keratin ritual lasted for months without frizz.', 'comment' => 'My hair has never looked silkier! The keratin ritual lasted for months without frizz.', 'avatar' => 'assets/website_builder/Templates/Salon_spa/svc_keratin.webp', 'image' => 'assets/website_builder/Templates/Salon_spa/svc_keratin.webp'],
            ['name' => 'Kavya Nair', 'role' => 'Couple Spa Guest', 'rating' => 5, 'quote' => 'Booked the Couple Spa Retreat for our anniversary — pure serenity and aromatic bliss!', 'comment' => 'Booked the Couple Spa Retreat for our anniversary — pure serenity and aromatic bliss!', 'avatar' => 'assets/website_builder/Templates/Salon_spa/pkg_couple_spa.webp', 'image' => 'assets/website_builder/Templates/Salon_spa/pkg_couple_spa.webp'],
            ['name' => 'Meera Joshi', 'role' => 'Facial Regular', 'rating' => 5, 'quote' => 'The 24K Gold Facial gave me an instant glass-skin glow before my sister\'s reception.', 'comment' => 'The 24K Gold Facial gave me an instant glass-skin glow before my sister\'s reception.', 'avatar' => 'assets/website_builder/Templates/Salon_spa/svc_gold_facial.webp', 'image' => 'assets/website_builder/Templates/Salon_spa/svc_gold_facial.webp'],
        ];

        $setting->blogs_data = [
            [
                'id' => 1,
                'title' => 'Pre-Bridal Skincare Routine: 30 Days to Glass Skin',
                'category' => 'Bridal Care',
                'date' => 'May 10, 2025',
                'author' => 'GlowStudio Experts',
                'image' => 'assets/website_builder/Templates/Salon_spa/svc_skin.jpg',
                'excerpt' => 'Discover the dermatologist-approved facials, hydration rituals, and weekly treatments for an effortless wedding glow.',
                'content' => 'Preparing for your wedding day starts with calm, deeply hydrated skin. Our 30-day pre-bridal calendar combines gentle enzymatic exfoliation, LED light therapy, and customized botanical serums.',
            ],
            [
                'id' => 2,
                'title' => 'Top 5 Bridal Hairstyles Trending This Wedding Season',
                'category' => 'Hair & Styling',
                'date' => 'May 04, 2025',
                'author' => 'Rhea Mehta',
                'image' => 'assets/website_builder/Templates/Salon_spa/gallery_hairstyle.jpg',
                'excerpt' => 'From pearl-draped braided buns to soft Hollywood waves, explore timeless looks tailored for every ceremony.',
                'content' => 'Whether you are wearing a traditional crimson lehenga or a pastel reception gown, choosing the right floral & pearl hair accents elevates your entire bridal silhouette.',
            ],
            [
                'id' => 3,
                'title' => 'Why Aromatherapy & Hot Stone Spa Rituals Boost Wellness',
                'category' => 'Spa & Wellness',
                'date' => 'April 26, 2025',
                'author' => 'Wellness Desk',
                'image' => 'assets/website_builder/Templates/Salon_spa/svc_spa.jpg',
                'excerpt' => 'Learn how warm basalt stones and pure essential oils release deep tension and restore restful sleep.',
                'content' => 'Modern schedules leave little room for true rest. A 75-minute hot stone aromatherapy ritual calms the nervous system, improves circulation, and leaves your skin velvety soft.',
            ],
            [
                'id' => 4,
                'title' => 'Keratin vs Hair Botox: Which Smoothing Ritual Fits Your Hair?',
                'category' => 'Hair & Styling',
                'date' => 'April 18, 2025',
                'author' => 'GlowStudio Stylists',
                'image' => 'assets/website_builder/Templates/Salon_spa/svc_keratin.webp',
                'excerpt' => 'Compare shine longevity, frizz control, and deep protein repair before your next salon visit.',
                'content' => 'Choosing the right smoothing ritual depends on hair porosity and curl pattern. Our stylists customize sulfate-free keratin blends for mirror-like shine.',
            ],
            [
                'id' => 5,
                'title' => '24K Gold Facials: The Secret Behind Red-Carpet Radiance',
                'category' => 'Skin Care',
                'date' => 'April 10, 2025',
                'author' => 'Skin Care Team',
                'image' => 'assets/website_builder/Templates/Salon_spa/svc_gold_facial.webp',
                'excerpt' => 'Boost collagen luminosity and calm skin inflammation ahead of weddings and festive events.',
                'content' => 'Micro-gold leaf infusions paired with lymphatic massage brighten dull complexions and lock in dewy hydration for days.',
            ],
            [
                'id' => 6,
                'title' => 'How to Plan a Relaxing Couple Spa Day Retreat',
                'category' => 'Spa & Wellness',
                'date' => 'April 02, 2025',
                'author' => 'Wellness Desk',
                'image' => 'assets/website_builder/Templates/Salon_spa/pkg_couple_spa.webp',
                'excerpt' => 'From rose-petal foot soaks to lavender candle massages, unwind together in private luxury.',
                'content' => 'A curated couple spa suite pairs synchronized full-body massage with herbal tea service for unforgettable quality time.',
            ],
        ];

        $setting->social_links = [
            'facebook' => 'https://facebook.com',
            'instagram' => 'https://instagram.com',
            'youtube' => 'https://youtube.com',
            'pinterest' => 'https://pinterest.com',
        ];

        $setting->enable_call_btn = true;
        $setting->call_phone_number = '+91 98765 43210';
        $setting->enable_whatsapp_btn = true;
        $setting->whatsapp_number = '+919876543210';

        return $setting;
    }

    public static function createGymFitnessDefaultInstance($customerId = null): self
    {
        $setting = new self();
        $setting->customer_id = $customerId;
        $setting->template_type = 'gym_fitness';
        $setting->site_title = 'FitZone';
        $setting->logo_type = 'text';
        $setting->primary_color = '#7ED321';
        $setting->secondary_color = '#111827';
        $setting->phone = '+1 555 123 4567';
        $setting->email = 'hello@fitzone.com';
        $setting->address = '123 Fitness Street, New York, NY 10001';
        $setting->working_hours = 'Mon – Sun: 5:30 AM – 10:30 PM';
        $setting->footer_text = 'Stronger. Healthier. Happier.';

        $setting->hero_badge = 'Stronger. Healthier. Happier.';
        $setting->hero_title = "Transform Your\nFitness Journey";
        $setting->hero_subtitle = 'Get fit, stay healthy and achieve your goals with our expert trainers and world-class facilities.';
        $setting->hero_image = 'assets/website_builder/Templates/Gym_fitness/Dynamic Fitness Training Banner.png';
        $setting->primary_btn_text = 'Start Free Trial';
        $setting->primary_btn_url = '#pricing';
        $setting->secondary_btn_text = 'Watch Video';
        $setting->secondary_btn_url = '#about-fitzone';

        $setting->services_badge = 'Our Services';
        $setting->services_title = 'What We Offer';
        $setting->services_subtitle = 'Explore our wide range of fitness services designed for all fitness levels and goals.';

        $setting->portfolio_badge = 'Fitness Classes';
        $setting->portfolio_title = 'Fitness Classes';
        $setting->portfolio_subtitle = 'Choose from a variety of classes designed for all fitness levels.';

        $setting->about_hero_title = "More Than a Gym\nIt's a Lifestyle";
        $setting->about_hero_subtitle = 'At FitZone, we believe fitness is not just about looks, but about a healthier, happier and more confident you.';
        $setting->story_title = "More Than a Gym\nIt's a Lifestyle";
        $setting->story_text = 'At FitZone, we believe fitness is not just about looks, but about a healthier, happier and more confident you. Our state-of-the-art facilities, expert trainers and supportive community help you reach your goals faster.';

        $setting->stats_data = [
            ['number' => '50K+', 'label' => 'Happy Members', 'icon' => 'fa-users'],
            ['number' => '15+', 'label' => 'Awards Won', 'icon' => 'fa-trophy'],
            ['number' => '4.9/5', 'label' => 'Client Rating', 'icon' => 'fa-star'],
        ];

        $setting->services_data = [
            ['title' => 'Personal Training', 'desc' => '1-on-1 custom coaching', 'icon' => 'fa-dumbbell'],
            ['title' => 'Group Classes', 'desc' => 'High-energy sessions', 'icon' => 'fa-people-group'],
            ['title' => 'Nutrition Guidance', 'desc' => 'Tailored meal plans', 'icon' => 'fa-apple-whole'],
            ['title' => 'Health Assessment', 'desc' => 'Body & goal tracking', 'icon' => 'fa-heart-pulse'],
            ['title' => 'Yoga & Meditation', 'desc' => 'Mind & flexibility', 'icon' => 'fa-spa'],
            ['title' => 'Fitness Programs', 'desc' => 'Structured 12-week plans', 'icon' => 'fa-person-running'],
            ['title' => 'Boxing & Cardio', 'desc' => 'High-intensity bag work', 'icon' => 'fa-hand-fist'],
            ['title' => 'Mobility & Recovery', 'desc' => 'Guided stretch & foam roll', 'icon' => 'fa-bolt'],
            ['title' => 'CrossFit Conditioning', 'desc' => 'Functional strength circuits', 'icon' => 'fa-fire'],
        ];

        $setting->team_members_data = [
            ['name' => 'Sarah Johnson', 'role' => 'Fitness Coach', 'image' => 'assets/website_builder/Templates/Gym_fitness/trainer_1.jpg', 'facebook' => '#', 'instagram' => '#', 'youtube' => '#', 'linkedin' => '#'],
            ['name' => 'Mike Anderson', 'role' => 'Strength Coach', 'image' => 'assets/website_builder/Templates/Gym_fitness/trainer_2.jpg', 'facebook' => '#', 'instagram' => '#', 'youtube' => '#', 'linkedin' => '#'],
            ['name' => 'Emily Davis', 'role' => 'Yoga Trainer', 'image' => 'assets/website_builder/Templates/Gym_fitness/trainer_3.jpg', 'facebook' => '#', 'instagram' => '#', 'youtube' => '#', 'linkedin' => '#'],
            ['name' => 'David Wilson', 'role' => 'HIIT Trainer', 'image' => 'assets/website_builder/Templates/Gym_fitness/trainer_4.jpg', 'facebook' => '#', 'instagram' => '#', 'youtube' => '#', 'linkedin' => '#'],
            ['name' => 'Anna Taylor', 'role' => 'Wellness Coach', 'image' => 'https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?q=80&w=600&auto=format&fit=crop', 'facebook' => '#', 'instagram' => '#', 'youtube' => '#', 'linkedin' => '#'],
            ['name' => 'Chloe Bennett', 'role' => 'Pilates & Mobility', 'image' => 'assets/website_builder/Templates/Gym_fitness/trainer_5.webp', 'facebook' => '#', 'instagram' => '#', 'youtube' => '#', 'linkedin' => '#'],
            ['name' => 'Marcus Vance', 'role' => 'Boxing & Conditioning', 'image' => 'assets/website_builder/Templates/Gym_fitness/trainer_6.webp', 'facebook' => '#', 'instagram' => '#', 'youtube' => '#', 'linkedin' => '#'],
            ['name' => 'Rachel Kim', 'role' => 'Nutrition & Strength', 'image' => 'https://images.unsplash.com/photo-1594381898411-846e7d193883?q=80&w=600&auto=format&fit=crop', 'facebook' => '#', 'instagram' => '#', 'youtube' => '#', 'linkedin' => '#'],
        ];

        $setting->gym_fitness_data = [
            'logo_tagline' => 'Stronger. Healthier. Happier.',
            'header_cta_text' => 'Join Now',
            'hero_slides' => [
                [
                    'eyebrow' => 'Stronger. Healthier. Happier.',
                    'title' => "Transform Your\nFitness Journey",
                    'subtitle' => 'Get fit, stay healthy and achieve your goals with our expert trainers and world-class facilities.',
                    'btn_text' => 'Start Free Trial',
                    'secondary_btn_text' => 'Watch Video',
                    'accent_text' => "Your Fitness\nOur Priority",
                    'image' => 'assets/website_builder/Templates/Gym_fitness/Dynamic Fitness Training Banner.png',
                ],
                [
                    'eyebrow' => 'Elite Strength & Conditioning.',
                    'title' => "Push Beyond\nYour Limits",
                    'subtitle' => 'Train with certified coaches in strength, HIIT, functional fitness, and personalized nutrition.',
                    'btn_text' => 'Book Free Session',
                    'secondary_btn_text' => 'Explore Classes',
                    'accent_text' => "Train Hard\nLive Strong",
                    'image' => 'assets/website_builder/Templates/Gym_fitness/Focused Strength in a Modern Gym.png',
                ],
            ],
            'about_eyebrow' => 'ABOUT FITZONE',
            'about_title' => "More Than a Gym\nIt's a Lifestyle",
            'about_desc' => 'At FitZone, we believe fitness is not just about looks, but about a healthier, happier and more confident you. Our state-of-the-art facilities, expert trainers and supportive community help you reach your goals faster.',
            'about_image' => 'assets/website_builder/Templates/Gym_fitness/Focused Dumbbell Curl in Modern Gym.png',
            'about_video_url' => '#classes',
            'about_btn_text' => 'Learn More',
            'trainers_title' => 'Our Expert Trainers',
            'trainers_subtitle' => 'Train with the best. Achieve more together.',
            'trainers_btn_text' => 'Meet Our Trainers',
            'classes_title' => 'Fitness Classes',
            'classes_subtitle' => 'Choose from a variety of classes designed for all fitness levels.',
            'classes_btn_text' => 'View All Classes',
            'classes' => [
                ['title' => 'Strength Training', 'category' => 'Strength', 'schedule' => 'Mon / Wed / Fri • 7:00 AM', 'image' => 'assets/website_builder/Templates/Gym_fitness/class_strength.jpg'],
                ['title' => 'Yoga & Meditation', 'category' => 'Mindfulness', 'schedule' => 'Daily • 6:30 AM', 'image' => 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?q=80&w=700&auto=format&fit=crop'],
                ['title' => 'Zumba Fitness', 'category' => 'Dance Cardio', 'schedule' => 'Tue / Thu • 6:00 PM', 'image' => 'https://images.unsplash.com/photo-1518611012118-696072aa579a?q=80&w=700&auto=format&fit=crop'],
                ['title' => 'Cardio Blast', 'category' => 'Endurance', 'schedule' => 'Mon / Thu • 7:30 PM', 'image' => 'https://images.unsplash.com/photo-1538805060514-97d9cc17730c?q=80&w=700&auto=format&fit=crop'],
                ['title' => 'HIIT Workouts', 'category' => 'High Intensity', 'schedule' => 'Tue / Sat • 8:00 AM', 'image' => 'https://images.unsplash.com/photo-1517836357463-d25dfeac3438?q=80&w=700&auto=format&fit=crop'],
                ['title' => 'Boxing & Conditioning', 'category' => 'Combat Fitness', 'schedule' => 'Mon / Fri • 6:30 PM', 'image' => 'https://images.unsplash.com/photo-1549719386-74dfcbf7dbed?q=80&w=700&auto=format&fit=crop'],
                ['title' => 'CrossFit Power', 'category' => 'Functional', 'schedule' => 'Wed / Sat • 7:00 AM', 'image' => 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?q=80&w=700&auto=format&fit=crop'],
                ['title' => 'Pilates & Core', 'category' => 'Flexibility', 'schedule' => 'Thu / Sun • 8:30 AM', 'image' => 'https://images.unsplash.com/photo-1518611012118-696072aa579a?q=80&w=700&auto=format&fit=crop'],
            ],
            'pricing_title' => 'Our Pricing Plans',
            'pricing_subtitle' => 'Flexible plans to fit your fitness goals.',
            'pricing_save_badge' => 'Save 20%',
            'plans' => [
                [
                    'name' => 'Basic Plan',
                    'tagline' => 'Perfect for beginners',
                    'monthly_price' => '₹1,499',
                    'yearly_price' => '₹1,199',
                    'is_popular' => false,
                    'popular_badge' => '',
                    'features' => "Access to Gym\nGroup Classes\nBasic Support",
                    'btn_text' => 'Get Started',
                ],
                [
                    'name' => 'Premium Plan',
                    'tagline' => 'For serious fitness lovers',
                    'monthly_price' => '₹2,499',
                    'yearly_price' => '₹1,999',
                    'is_popular' => true,
                    'popular_badge' => 'Most Popular',
                    'features' => "Personal Training\nNutrition Guidance\nPriority Support",
                    'btn_text' => 'Get Started',
                ],
                [
                    'name' => 'Elite Plan',
                    'tagline' => 'For ultimate results',
                    'monthly_price' => '₹3,999',
                    'yearly_price' => '₹3,199',
                    'is_popular' => false,
                    'popular_badge' => '',
                    'features' => "Personal Training\nNutrition Plan\nVIP Support",
                    'btn_text' => 'Get Started',
                ],
                [
                    'name' => 'Couple & Pro Plan',
                    'tagline' => 'Train together & save more',
                    'monthly_price' => '₹5,499',
                    'yearly_price' => '₹4,399',
                    'is_popular' => false,
                    'popular_badge' => '',
                    'features' => "Dual Membership Access\nDedicated Coach\nRecovery & Sauna",
                    'btn_text' => 'Get Started',
                ],
            ],
            'testimonials_title' => 'What Our Members Say',
            'testimonials_subtitle' => 'Real people. Real results.',
            'testimonial_banner_image' => 'assets/website_builder/Templates/Gym_fitness/Athletic Woman Curling Dumbbells in a Green Gym Setting.png',
            'blog_title' => 'Latest Blog & Tips',
            'blog_subtitle' => 'Stay informed with expert tips and fitness advice.',
            'blog_btn_text' => 'View All Blogs',
            'newsletter_title' => 'Subscribe to Our Newsletter',
            'newsletter_subtitle' => 'Get fitness tips, special offers and more.',
        ];

        $setting->testimonials_data = [
            [
                'name' => 'Jessica Miller',
                'role' => 'Regular Member',
                'rating' => 5,
                'quote' => 'FitZone has completely transformed my fitness journey. The trainers are amazing and the community is so supportive!',
                'comment' => 'FitZone has completely transformed my fitness journey. The trainers are amazing and the community is so supportive!',
                'avatar' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?q=80&w=300&auto=format&fit=crop',
            ],
            [
                'name' => 'Marcus Cole',
                'role' => 'Strength Athlete',
                'rating' => 5,
                'quote' => 'Best strength and conditioning equipment in town. My deadlift and stamina improved dramatically in 3 months!',
                'comment' => 'Best strength and conditioning equipment in town. My deadlift and stamina improved dramatically in 3 months!',
                'avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=300&auto=format&fit=crop',
            ],
            [
                'name' => 'Priya Menon',
                'role' => 'HIIT & Yoga Member',
                'rating' => 5,
                'quote' => 'The morning HIIT and mobility classes keep me energized all week. Spotless locker rooms and friendly coaches!',
                'comment' => 'The morning HIIT and mobility classes keep me energized all week. Spotless locker rooms and friendly coaches!',
                'avatar' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=300&auto=format&fit=crop',
            ],
            [
                'name' => 'Rohan Deshmukh',
                'role' => 'Transformation Member',
                'rating' => 5,
                'quote' => 'Lost 12 kg in 16 weeks with personalized macro coaching and structured strength sessions.',
                'comment' => 'Lost 12 kg in 16 weeks with personalized macro coaching and structured strength sessions.',
                'avatar' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?q=80&w=300&auto=format&fit=crop',
            ],
            [
                'name' => 'Chloe Bennett',
                'role' => 'Boxing Member',
                'rating' => 5,
                'quote' => 'Boxing & conditioning sessions are the ultimate stress buster after work. Love the high-energy atmosphere!',
                'comment' => 'Boxing & conditioning sessions are the ultimate stress buster after work. Love the high-energy atmosphere!',
                'avatar' => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?q=80&w=300&auto=format&fit=crop',
            ],
            [
                'name' => 'Arjun Kapoor',
                'role' => 'Elite Plan Member',
                'rating' => 5,
                'quote' => 'Having dedicated recovery guidance alongside heavy lifting took my athletic performance to the next level.',
                'comment' => 'Having dedicated recovery guidance alongside heavy lifting took my athletic performance to the next level.',
                'avatar' => 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?q=80&w=300&auto=format&fit=crop',
            ],
        ];

        $setting->blogs_data = [
            [
                'id' => 1,
                'title' => '10 Effective Home Workouts You Can Do Anywhere',
                'category' => 'Workouts',
                'date' => 'Apr 25, 2025',
                'author' => 'Sarah Johnson',
                'image' => 'https://images.unsplash.com/photo-1518611012118-696072aa579a?q=80&w=700&auto=format&fit=crop',
                'excerpt' => 'Stay consistent even on busy days with these 20-minute bodyweight circuits designed by our head coaches.',
                'content' => 'Consistency beats intensity when building a lifelong fitness habit. Combine squats, push-ups, mountain climbers, and planks in a 4-round EMOM routine for full-body conditioning anywhere.',
            ],
            [
                'id' => 2,
                'title' => 'Healthy Eating Tips for a Better You',
                'category' => 'Nutrition',
                'date' => 'Apr 20, 2025',
                'author' => 'Anna Taylor',
                'image' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?q=80&w=700&auto=format&fit=crop',
                'excerpt' => 'Simple macro-balanced meal prep strategies to fuel lean muscle recovery and steady daily energy.',
                'content' => 'Pair lean protein with colorful fibrous vegetables and complex carbohydrates within 60 minutes after training to maximize recovery and keep cravings away.',
            ],
            [
                'id' => 3,
                'title' => 'How to Stay Motivated on Your Fitness Journey',
                'category' => 'Mindset',
                'date' => 'Apr 15, 2025',
                'author' => 'Mike Anderson',
                'image' => 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?q=80&w=700&auto=format&fit=crop',
                'excerpt' => 'Practical goal-setting frameworks and habit trackers used by our top transformation members.',
                'content' => 'Focus on small weekly milestones rather than overnight perfection. Training with a coach or community group boosts long-term adherence by over 70%.',
            ],
            [
                'id' => 4,
                'title' => 'Strength vs Cardio: Finding Your Optimal Weekly Split',
                'category' => 'Training',
                'date' => 'Apr 10, 2025',
                'author' => 'Marcus Vance',
                'image' => 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?q=80&w=700&auto=format&fit=crop',
                'excerpt' => 'Balance progressive overload with zone-2 cardio for lean muscle and cardiovascular endurance.',
                'content' => 'Three strength days paired with two conditioning sessions builds sustainable strength without burnout.',
            ],
            [
                'id' => 5,
                'title' => 'Why Mobility & Foam Rolling Prevent Gym Injuries',
                'category' => 'Recovery',
                'date' => 'Apr 04, 2025',
                'author' => 'Rachel Kim',
                'image' => 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?q=80&w=700&auto=format&fit=crop',
                'excerpt' => 'Spend 10 minutes before and after lifting to unlock hip, shoulder, and ankle range of motion.',
                'content' => 'Dynamic warm-ups and targeted mobility drills keep joints healthy as your training weights increase.',
            ],
            [
                'id' => 6,
                'title' => 'Boxing Conditioning: Burn Fat & Build Explosive Power',
                'category' => 'Combat Fitness',
                'date' => 'Mar 28, 2025',
                'author' => 'Chloe Bennett',
                'image' => 'https://images.unsplash.com/photo-1549719386-74dfcbf7dbed?q=80&w=700&auto=format&fit=crop',
                'excerpt' => 'High-tempo bag rounds sharpen footwork, core rotation, and anaerobic stamina.',
                'content' => 'Boxing intervals engage your entire kinetic chain while delivering unmatched calorie burn and mental focus.',
            ],
        ];

        $setting->social_links = [
            'facebook' => 'https://facebook.com',
            'instagram' => 'https://instagram.com',
            'youtube' => 'https://youtube.com',
            'linkedin' => 'https://linkedin.com',
        ];

        $setting->enable_call_btn = true;
        $setting->call_phone_number = '+1 555 123 4567';
        $setting->enable_whatsapp_btn = true;
        $setting->whatsapp_number = '+15551234567';

        return $setting;
    }

    public static function createDoctorClinicDefaultInstance($customerId = null): self
    {
        $setting = new self();
        $setting->customer_id = $customerId;
        $setting->template_type = 'doctor_clinic';
        $setting->site_title = 'CarePlus';
        $setting->logo_type = 'text';
        $setting->primary_color = '#0066CC';
        $setting->secondary_color = '#0A2540';
        $setting->phone = '+1 555 123 4567';
        $setting->email = 'info@careplus.com';
        $setting->address = '123 Healthcare Blvd, New York, NY 10001';
        $setting->working_hours = 'Mon – Sun: 8:00 AM – 9:00 PM';
        $setting->footer_text = 'Your trusted partner in health and wellness. We are here to care, always.';

        $setting->hero_badge = 'Trusted Healthcare Partner';
        $setting->hero_title = "Your Health\nOur Priority";
        $setting->hero_subtitle = 'Expert care from Doctors, Dentists and Physicians — all under one roof.';
        $setting->hero_image = 'assets/website_builder/Templates/Doctor_clinic/hero_banner.webp';
        $setting->primary_btn_text = 'Book Appointment';
        $setting->primary_btn_url = '#book-appointment';
        $setting->secondary_btn_text = 'Watch Video';
        $setting->secondary_btn_url = '#about-careplus';

        $setting->services_badge = 'Our Services';
        $setting->services_title = 'Comprehensive Healthcare Services';
        $setting->services_subtitle = 'From preventive care to specialized treatments, we\'ve got you covered.';

        $setting->portfolio_badge = 'Our Doctors';
        $setting->portfolio_title = 'Meet Our Medical Team';
        $setting->portfolio_subtitle = 'Experienced. Certified. Caring.';

        $setting->about_hero_title = 'Compassionate Care for a Healthier Tomorrow';
        $setting->about_hero_subtitle = 'We combine expertise, advanced technology and a patient-first approach to deliver the best healthcare services for you and your family.';
        $setting->story_title = 'Compassionate Care for a Healthier Tomorrow';
        $setting->story_text = 'We combine expertise, advanced technology and a patient-first approach to deliver the best healthcare services for you and your family.';

        $setting->stats_data = [
            ['number' => 'Trusted', 'label' => '& Secure', 'icon' => 'fa-shield-halved'],
            ['number' => '50K+', 'label' => 'Happy Patients', 'icon' => 'fa-users'],
            ['number' => '4.9/5', 'label' => 'Patient Rating', 'icon' => 'fa-star'],
        ];

        $setting->services_data = [
            ['title' => 'General Medicine', 'desc' => 'Primary & family healthcare consultations', 'icon' => 'fa-stethoscope'],
            ['title' => 'Dental Care', 'desc' => 'Preventive, cosmetic & restorative dentistry', 'icon' => 'fa-tooth'],
            ['title' => 'Specialist Consultation', 'desc' => 'Cardiology, pediatrics & orthopedics', 'icon' => 'fa-user-doctor'],
            ['title' => 'Vaccination & Immunization', 'desc' => 'Safe & timely immunizations for all ages', 'icon' => 'fa-syringe'],
            ['title' => 'Diagnostics Services', 'desc' => 'Accurate lab testing & digital imaging', 'icon' => 'fa-microscope'],
            ['title' => 'Wellness Programs', 'desc' => 'Holistic preventive health checkups', 'icon' => 'fa-heart-pulse'],
            ['title' => 'Cardiology Care', 'desc' => 'Comprehensive heart health & ECG screening', 'icon' => 'fa-heartbeat'],
            ['title' => 'Pediatrics & Child Care', 'desc' => 'Dedicated care for infants, kids & teens', 'icon' => 'fa-baby'],
            ['title' => 'Orthopedic & Physio', 'desc' => 'Joint care, sports injury & rehabilitation', 'icon' => 'fa-bone'],
        ];

        $setting->team_members_data = [
            ['name' => 'Dr. Michael Brown', 'role' => 'General Physician', 'rating' => '4.9 (2k+)', 'image' => 'assets/website_builder/Templates/Doctor_clinic/doctor_1.jpg', 'facebook' => '#', 'instagram' => '#', 'youtube' => '#', 'linkedin' => '#'],
            ['name' => 'Dr. Sarah Wilson', 'role' => 'Dentist', 'rating' => '4.8 (1.5k+)', 'image' => 'assets/website_builder/Templates/Doctor_clinic/doctor_2.jpg', 'facebook' => '#', 'instagram' => '#', 'youtube' => '#', 'linkedin' => '#'],
            ['name' => 'Dr. James Taylor', 'role' => 'Cardiologist', 'rating' => '4.8 (1.2k+)', 'image' => 'assets/website_builder/Templates/Doctor_clinic/doctor_3.jpg', 'facebook' => '#', 'instagram' => '#', 'youtube' => '#', 'linkedin' => '#'],
            ['name' => 'Dr. Emily Davis', 'role' => 'Pediatrician', 'rating' => '4.9 (1.8k+)', 'image' => 'assets/website_builder/Templates/Doctor_clinic/doctor_4.jpg', 'facebook' => '#', 'instagram' => '#', 'youtube' => '#', 'linkedin' => '#'],
            ['name' => 'Dr. Olivia Martin', 'role' => 'Dermatologist', 'rating' => '4.9 (1.4k+)', 'image' => 'assets/website_builder/Templates/Doctor_clinic/doctor_5.webp', 'facebook' => '#', 'instagram' => '#', 'youtube' => '#', 'linkedin' => '#'],
            ['name' => 'Dr. Ethan Brooks', 'role' => 'Orthopedic Specialist', 'rating' => '4.8 (1.1k+)', 'image' => 'assets/website_builder/Templates/Doctor_clinic/doctor_6.webp', 'facebook' => '#', 'instagram' => '#', 'youtube' => '#', 'linkedin' => '#'],
            ['name' => 'Dr. Sophia Patel', 'role' => 'Neurologist', 'rating' => '4.9 (1.6k+)', 'image' => 'assets/website_builder/Templates/Doctor_clinic/doctor_7.webp', 'facebook' => '#', 'instagram' => '#', 'youtube' => '#', 'linkedin' => '#'],
        ];

        $setting->doctor_clinic_data = [
            'logo_tagline' => 'Health for a Better Life',
            'header_cta_text' => 'Book Appointment',
            'hero_slides' => [
                [
                    'eyebrow' => 'Trusted Healthcare Partner',
                    'title' => "Your Health\nOur Priority",
                    'subtitle' => 'Expert care from Doctors, Dentists and Physicians — all under one roof.',
                    'btn_text' => 'Book Appointment',
                    'secondary_btn_text' => 'Watch Video',
                    'image' => 'assets/website_builder/Templates/Doctor_clinic/hero_banner.webp',
                ],
                [
                    'eyebrow' => '24/7 Modern Clinic & Diagnostics',
                    'title' => "Compassionate\nMedical Care",
                    'subtitle' => 'Personalized preventive checkups, dental care, and specialist consultations with minimal wait times.',
                    'btn_text' => 'Book Appointment',
                    'secondary_btn_text' => 'Our Services',
                    'image' => 'assets/website_builder/Templates/Doctor_clinic/hero_banner2.webp',
                ],
            ],
            'about_eyebrow' => 'About CarePlus',
            'about_title' => 'Compassionate Care for a Healthier Tomorrow',
            'about_desc' => 'We combine expertise, advanced technology and a patient-first approach to deliver the best healthcare services for you and your family.',
            'about_image' => 'assets/website_builder/Templates/Doctor_clinic/aboutus.webp',
            'about_video_url' => '#services',
            'about_btn_text' => 'Learn More',
            'about_highlights' => [
                ['icon' => 'fa-heart-pulse', 'title' => 'Expert Medical Team', 'subtitle' => 'Skilled & Certified'],
                ['icon' => 'fa-clock', 'title' => '24/7 Support', 'subtitle' => 'Always Here for You'],
                ['icon' => 'fa-shield-halved', 'title' => 'Advanced Facilities', 'subtitle' => 'State-of-the-Art Care'],
            ],
            'doctors_badge' => 'Our Doctors',
            'doctors_title' => 'Meet Our Medical Team',
            'doctors_subtitle' => 'Experienced. Certified. Caring.',
            'testimonials_badge' => 'Testimonials',
            'testimonials_title' => 'What Our Patients Say',
            'testimonials_subtitle' => 'Real stories. Real care.',
            'cta_title' => 'Ready to Prioritize Your Health?',
            'cta_subtitle' => 'Book an appointment today and take the first step towards better health.',
            'cta_btn_text' => 'Book Appointment',
            'newsletter_title' => 'Book Your Consultation',
            'newsletter_subtitle' => 'Get priority appointments, health tips, and specialist care.',
            'newsletter_btn_text' => 'Book Appointment',
        ];

        $setting->testimonials_data = [
            [
                'name' => 'Jessica Miller',
                'role' => 'Patient',
                'rating' => 5,
                'quote' => 'CarePlus has been a blessing for our family. The doctors are incredible and the care is outstanding!',
                'comment' => 'CarePlus has been a blessing for our family. The doctors are incredible and the care is outstanding!',
                'avatar' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?q=80&w=300&auto=format&fit=crop',
            ],
            [
                'name' => 'Robert Chen',
                'role' => 'Dental Patient',
                'rating' => 5,
                'quote' => 'Clean facilities, zero wait time, and genuinely caring physicians who listen carefully to every concern.',
                'comment' => 'Clean facilities, zero wait time, and genuinely caring physicians who listen carefully to every concern.',
                'avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=300&auto=format&fit=crop',
            ],
            [
                'name' => 'Amanda Davis',
                'role' => 'Parent',
                'rating' => 5,
                'quote' => 'Dr. Emily Davis is wonderful with kids! Booking appointments online is effortless and fast.',
                'comment' => 'Dr. Emily Davis is wonderful with kids! Booking appointments online is effortless and fast.',
                'avatar' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?q=80&w=300&auto=format&fit=crop',
            ],
            [
                'name' => 'Suresh Iyer',
                'role' => 'Cardiology Patient',
                'rating' => 5,
                'quote' => 'Dr. James Taylor explained my ECG and preventive plan with patience and clarity. Truly reassuring.',
                'comment' => 'Dr. James Taylor explained my ECG and preventive plan with patience and clarity. Truly reassuring.',
                'avatar' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?q=80&w=300&auto=format&fit=crop',
            ],
            [
                'name' => 'Neha Kulkarni',
                'role' => 'Dermatology Patient',
                'rating' => 5,
                'quote' => 'Modern diagnostic lab under the same roof saved me multiple trips. Highly recommend CarePlus!',
                'comment' => 'Modern diagnostic lab under the same roof saved me multiple trips. Highly recommend CarePlus!',
                'avatar' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=300&auto=format&fit=crop',
            ],
            [
                'name' => 'Daniel Park',
                'role' => 'Orthopedic Patient',
                'rating' => 5,
                'quote' => 'After my sports knee injury, Dr. Ethan Brooks\' physiotherapy plan got me back to running in 6 weeks.',
                'comment' => 'After my sports knee injury, Dr. Ethan Brooks\' physiotherapy plan got me back to running in 6 weeks.',
                'avatar' => 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?q=80&w=300&auto=format&fit=crop',
            ],
        ];

        $setting->blogs_data = [
            [
                'id' => 1,
                'title' => 'Why Annual Preventive Health Checkups Matter',
                'category' => 'Preventive Care',
                'date' => 'Apr 25, 2025',
                'author' => 'Dr. Michael Brown',
                'image' => 'assets/website_builder/Templates/Doctor_clinic/blog_checkup.jpg',
                'excerpt' => 'Early detection through routine screenings helps prevent chronic conditions before symptoms start.',
                'content' => 'Scheduling an annual physical checkup allows your physician to track blood pressure, cholesterol, and key metabolic markers early for lifelong wellness.',
            ],
            [
                'id' => 2,
                'title' => '5 Daily Habits for Lifelong Dental Health',
                'category' => 'Dental Care',
                'date' => 'Apr 20, 2025',
                'author' => 'Dr. Sarah Wilson',
                'image' => 'assets/website_builder/Templates/Doctor_clinic/blog_dental.jpg',
                'excerpt' => 'Simple brushing, flossing, and bi-annual checkup habits to keep your smile healthy and bright.',
                'content' => 'Preventive dental cleanings every six months combined with gentle fluoride care protect enamel and gum health at every age.',
            ],
            [
                'id' => 3,
                'title' => 'Heart-Healthy Nutrition Tips from Our Cardiologists',
                'category' => 'Wellness',
                'date' => 'Apr 15, 2025',
                'author' => 'Dr. James Taylor',
                'image' => 'assets/website_builder/Templates/Doctor_clinic/blog_wellness.jpg',
                'excerpt' => 'Balanced meals rich in fiber, omega-3s, and antioxidants to support cardiovascular vitality.',
                'content' => 'Incorporate leafy greens, whole grains, and lean proteins into daily meals while staying hydrated and active for optimal heart health.',
            ],
            [
                'id' => 4,
                'title' => 'How Quality Sleep Boosts Your Immune System',
                'category' => 'Preventive Care',
                'date' => 'Apr 10, 2025',
                'author' => 'Dr. Olivia Martin',
                'image' => 'https://images.unsplash.com/photo-1541781774459-bb2af2f05b55?q=80&w=700&auto=format&fit=crop',
                'excerpt' => 'Consistent restorative sleep strengthens immunity, mood, and metabolic balance.',
                'content' => 'Adults need 7 to 9 hours of quality sleep per night to allow immune cells to regenerate and reduce systemic inflammation.',
            ],
            [
                'id' => 5,
                'title' => 'Pediatric Vaccination Schedule: A Parent Guide',
                'category' => 'Pediatrics',
                'date' => 'Apr 05, 2025',
                'author' => 'Dr. Emily Davis',
                'image' => 'https://images.unsplash.com/photo-1584515933487-779824d29309?q=80&w=700&auto=format&fit=crop',
                'excerpt' => 'Stay on track with essential childhood immunizations for lifelong protection.',
                'content' => 'Timely childhood vaccinations protect against preventable illnesses and support healthy growth milestones.',
            ],
            [
                'id' => 6,
                'title' => 'Managing Blood Pressure Through Mindful Movement',
                'category' => 'Cardiology',
                'date' => 'Apr 01, 2025',
                'author' => 'Dr. Ethan Brooks',
                'image' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?q=80&w=700&auto=format&fit=crop',
                'excerpt' => 'Daily low-impact exercise and stress management help maintain healthy blood pressure.',
                'content' => 'Thirty minutes of brisk walking, stretching, or breathing exercises daily significantly improves vascular elasticity.',
            ],
        ];

        $setting->social_links = [
            'facebook' => 'https://facebook.com',
            'twitter' => 'https://x.com',
            'linkedin' => 'https://linkedin.com',
            'youtube' => 'https://youtube.com',
            'instagram' => 'https://instagram.com',
        ];

        $setting->enable_call_btn = true;
        $setting->call_phone_number = '+1 555 123 4567';
        $setting->enable_whatsapp_btn = true;
        $setting->whatsapp_number = '+15551234567';

        return $setting;
    }

    public static function createFinanceDefaultInstance($customerId = null): self
    {
        $setting = new self();
        $setting->customer_id = $customerId;
        $setting->template_type = 'finance';
        $setting->site_title = 'Financia';
        $setting->email = 'support@financia.com';
        $setting->phone = '1800-123-4567';
        $setting->address = '123 Finance Avenue, New Delhi, 110001';
        $setting->footer_about = 'Your trusted financial partner for a brighter and more secure future.';
        $setting->copyright_text = '© ' . date('Y') . ' Financia. All Rights Reserved.';
        $setting->primary_color = '#0B2447';
        $setting->secondary_color = '#F4C44E';
        $setting->accent_color = '#19376D';

        $setting->hero_badge = 'Trusted Financial Partner';
        $setting->hero_title = "Your Financial\nGoals, Our Priority";
        $setting->hero_subtitle = 'Get the right loan, at the right time, with the best rates. Plan. Borrow. Grow.';
        $setting->hero_image = 'assets/website_builder/Templates/Finance/Blue Home Showcase Banner.png';
        $setting->primary_btn_text = 'Apply for a Loan';
        $setting->primary_btn_url = '#apply-loan';
        $setting->secondary_btn_text = 'Watch Video';
        $setting->secondary_btn_url = '#how-it-works';

        $setting->about_badge = 'About Financia';
        $setting->about_title = 'Building a Stronger Financial Future Together';
        $setting->about_desc_1 = 'At Financia, we believe in empowering individuals and businesses with simple, transparent and reliable financial solutions. Whether it\'s a personal loan, home loan or business growth, we\'re here to support your dreams.';
        $setting->about_image = 'assets/website_builder/Templates/Finance/about_building.jpg';

        $setting->services_badge = 'Our Loan Solutions';
        $setting->services_title = 'Find the Perfect Loan for Your Needs';
        $setting->services_subtitle = 'Flexible loan products tailored for homeowners, drivers, professionals, and growing businesses.';

        $setting->stats_data = [
            ['icon' => 'fa-shield-halved', 'number' => 'Trusted by', 'label' => '5M+ Customers'],
            ['icon' => 'fa-star', 'number' => '4.8/5', 'label' => 'Customer Rating'],
            ['icon' => 'fa-handshake', 'number' => '15+ Years', 'label' => 'of Excellence'],
            ['icon' => 'fa-landmark', 'number' => '100+ Branches', 'label' => 'Across India'],
        ];

        $setting->finance_data = [
            'logo_tagline' => 'Grow Together',
            'header_cta_text' => 'Apply Now',
            'hero_slides' => [
                [
                    'title' => "Your Financial\nGoals, Our Priority",
                    'subtitle' => 'Get the right loan, at the right time, with the best rates. Plan. Borrow. Grow.',
                    'image' => 'assets/website_builder/Templates/Finance/Blue Home Showcase Banner.png',
                ],
                [
                    'title' => "Turn Your Dream\nHome Into Reality",
                    'subtitle' => 'Low-interest home loans with instant digital approval and flexible tenures up to 20 years.',
                    'image' => 'assets/website_builder/Templates/Finance/Modern Villa Blue Gradient Banner.png',
                ],
                [
                    'title' => "Plan Better.\nBorrow Smarter.",
                    'subtitle' => 'Transparent personal, car, and business financing built for growing Indian families.',
                    'image' => 'assets/website_builder/Templates/Finance/Optimistic Family Home Banner.png',
                ],
            ],
            'hero_bullets' => [
                'Low Interest Rates',
                'Fast & Easy Process',
                'Flexible Repayment',
            ],
            'why_choose_card_title' => 'Why Choose Us?',
            'why_choose_card_items' => [
                ['icon' => 'fa-percent', 'title' => 'Competitive Interest Rates'],
                ['icon' => 'fa-file-shield', 'title' => '100% Transparent Process'],
                ['icon' => 'fa-bolt', 'title' => 'Quick Approval'],
                ['icon' => 'fa-headset', 'title' => 'Dedicated Support'],
                ['icon' => 'fa-sliders', 'title' => 'Flexible Options'],
            ],
            'loan_solutions' => [
                [
                    'slug' => 'home-loan',
                    'title' => 'Home Loan',
                    'headline' => "Turn Your Dream Home\nInto Reality",
                    'subtitle' => 'Turn your dream home into reality',
                    'icon' => 'fa-house',
                    'image' => 'assets/website_builder/Templates/Finance/loan_home.jpg',
                    'btn_text' => 'Apply Now',
                    'rate' => '6.50% p.a.',
                    'max_tenure' => 'Up to 30 Years',
                    'max_amount' => '₹5 Crore',
                    'approval_time' => 'Within 24 Hours',
                ],
                [
                    'slug' => 'car-loan',
                    'title' => 'Car Loan',
                    'headline' => "Drive Your Dream Car\nWith Easy EMIs",
                    'subtitle' => 'Drive your dream car with ease',
                    'icon' => 'fa-car',
                    'image' => 'assets/website_builder/Templates/Finance/loan_car.png',
                    'btn_text' => 'Apply Now',
                    'rate' => '8.75% p.a.',
                    'max_tenure' => 'Up to 7 Years',
                    'max_amount' => '₹1 Crore',
                    'approval_time' => 'Within 12 Hours',
                ],
                [
                    'slug' => 'personal-loan',
                    'title' => 'Personal Loan',
                    'headline' => "Instant Funds For\nLife's Big Moments",
                    'subtitle' => "For life's important goals",
                    'icon' => 'fa-user',
                    'image' => 'assets/website_builder/Templates/Finance/loan_personal.jpg',
                    'btn_text' => 'Apply Now',
                    'rate' => '10.50% p.a.',
                    'max_tenure' => 'Up to 5 Years',
                    'max_amount' => '₹25 Lakhs',
                    'approval_time' => 'Within 4 Hours',
                ],
                [
                    'slug' => 'business-loan',
                    'title' => 'Business Loan',
                    'headline' => "Fuel Your Business\nWithout Limits",
                    'subtitle' => 'Grow your business without limits',
                    'icon' => 'fa-briefcase',
                    'image' => 'assets/website_builder/Templates/Finance/loan_business.jpg',
                    'btn_text' => 'Apply Now',
                    'rate' => '11.25% p.a.',
                    'max_tenure' => 'Up to 10 Years',
                    'max_amount' => '₹2 Crore',
                    'approval_time' => 'Within 24 Hours',
                ],
                [
                    'slug' => 'education-loan',
                    'title' => 'Education Loan',
                    'headline' => "Invest In Your Future\nWith Easy Study Loans",
                    'subtitle' => 'Fund higher studies in India or abroad',
                    'icon' => 'fa-graduation-cap',
                    'image' => 'assets/website_builder/Templates/Finance/about_building.jpg',
                    'btn_text' => 'Apply Now',
                    'rate' => '8.25% p.a.',
                    'max_tenure' => 'Up to 15 Years',
                    'max_amount' => '₹1.5 Crore',
                    'approval_time' => 'Within 48 Hours',
                ],
                [
                    'slug' => 'gold-loan',
                    'title' => 'Gold Loan',
                    'headline' => "Unlock The Value\nOf Your Gold Instantly",
                    'subtitle' => 'Quick cash with minimal paperwork',
                    'icon' => 'fa-coins',
                    'image' => 'assets/website_builder/Templates/Finance/offer_money_bag.jpg',
                    'btn_text' => 'Apply Now',
                    'rate' => '7.90% p.a.',
                    'max_tenure' => 'Up to 3 Years',
                    'max_amount' => '₹50 Lakhs',
                    'approval_time' => 'Within 30 Mins',
                ],
                [
                    'slug' => 'property-loan',
                    'title' => 'Loan Against Property',
                    'headline' => "Leverage Your Property\nFor Big Goals",
                    'subtitle' => 'High-value secured loans at low rates',
                    'icon' => 'fa-building',
                    'image' => 'assets/website_builder/Templates/Finance/Modern Villa Blue Gradient Banner.png',
                    'btn_text' => 'Apply Now',
                    'rate' => '8.95% p.a.',
                    'max_tenure' => 'Up to 20 Years',
                    'max_amount' => '₹10 Crore',
                    'approval_time' => 'Within 72 Hours',
                ],
                [
                    'slug' => 'two-wheeler-loan',
                    'title' => 'Two-Wheeler Loan',
                    'headline' => "Ride Your Dream Bike\nWith Zero Hassle",
                    'subtitle' => 'Instant approval with low down payment',
                    'icon' => 'fa-motorcycle',
                    'image' => 'assets/website_builder/Templates/Finance/loan_car.png',
                    'btn_text' => 'Apply Now',
                    'rate' => '9.99% p.a.',
                    'max_tenure' => 'Up to 5 Years',
                    'max_amount' => '₹5 Lakhs',
                    'approval_time' => 'Instant Approval',
                ],
            ],
            'emi_badge' => 'EMI Calculator',
            'emi_title' => "Calculate Your EMI\nin Seconds",
            'emi_subtitle' => 'Plan better. Borrow smarter.',
            'emi_image' => 'assets/website_builder/Templates/Finance/emi_calc_house.jpg',
            'emi_bg_image' => 'assets/website_builder/Templates/Finance/emicalculateback.png',
            'emi_btn_text' => 'Calculate EMI',
            'emi_default_amount' => 500000,
            'emi_default_tenure' => 5,
            'emi_loan_types' => [
                ['label' => 'Home Loan', 'rate' => 10.5],
                ['label' => 'Car Loan', 'rate' => 9.5],
                ['label' => 'Personal Loan', 'rate' => 12.0],
            ],
            'growth_badge' => 'Why Choose Financia?',
            'growth_title' => 'Your Growth Partner',
            'growth_features' => [
                ['icon' => 'fa-percent', 'title' => 'Lowest Interest Rates'],
                ['icon' => 'fa-bolt', 'title' => 'Instant Approval'],
                ['icon' => 'fa-shield-halved', 'title' => '100% Secure & Transparent'],
                ['icon' => 'fa-headset', 'title' => 'Dedicated Support'],
                ['icon' => 'fa-calendar-check', 'title' => 'Flexible Repayment'],
                ['icon' => 'fa-handshake', 'title' => 'No Hidden Charges'],
            ],
            'offer_badge' => 'Special Offer',
            'offer_title' => "Get Up to\n₹5 Lakhs\nInstantly!",
            'offer_subtitle' => 'Your goals, our support.',
            'offer_btn_text' => 'Apply Now',
            'offer_image' => 'assets/website_builder/Templates/Finance/offer_money_bag.jpg',
            'offer_bg_image' => 'assets/website_builder/Templates/Finance/financialfreedonbg.png',
            'workflow_badge' => 'How It Works',
            'workflow_title' => 'A Simple & Hassle-Free Process',
            'workflow_tag' => "Easy Steps.\nBig Possibilities.",
            'workflow_steps' => [
                ['icon' => 'fa-file-lines', 'title' => 'Fill the Online Application'],
                ['icon' => 'fa-circle-check', 'title' => 'Get Instant Approval'],
                ['icon' => 'fa-cloud-arrow-up', 'title' => 'Upload Documents (Securely)'],
                ['icon' => 'fa-handshake', 'title' => 'Receive Your Funds directly'],
            ],
            'impact_badge' => 'Our Impact',
            'impact_title' => 'A Legacy of Trust & Growth',
            'impact_stats' => [
                ['icon' => 'fa-users', 'value' => '5M+', 'label' => 'Happy Customers'],
                ['icon' => 'fa-trophy', 'value' => '15+', 'label' => 'Years of Excellence'],
                ['icon' => 'fa-award', 'value' => '100+', 'label' => 'Branches'],
            ],
            'faq_title' => 'Frequently Asked Questions',
            'faq_subtitle' => 'Find answers to common queries',
            'faq_image' => 'assets/website_builder/Templates/Finance/faq_man.jpg',
            'faqs' => [
                ['q' => 'What is the minimum salary required for a loan?', 'a' => 'Salaried applicants with a minimum monthly income of ₹20,000 and self-employed professionals with 2+ years of business continuity are eligible to apply.'],
                ['q' => 'How long does loan approval take?', 'a' => 'Digital eligibility checks are instant, and final approval with document verification typically completes within 24 to 48 hours.'],
                ['q' => 'Can I prepay my loan?', 'a' => 'Yes! We offer flexible part-prepayment and foreclosure options with minimal or zero charges depending on your loan product.'],
            ],
            'newsletter_title' => 'Subscribe to Our Newsletter',
            'newsletter_subtitle' => 'Get the latest updates, offers and financial tips.',
            'newsletter_btn_text' => 'Subscribe',
            'services_strip_badge' => 'Our Loan Services',
            'partners_title' => 'Our Trusted Partners',
            'partners_trust_title' => 'Secure. Reliable. Always.',
            'partners_trust_subtitle' => 'Your trust is our biggest asset.',
            'trusted_partners' => [
                ['name' => 'BAJAJ FINANCE', 'icon' => 'fa-building-columns'],
                ['name' => 'HDFC BANK', 'icon' => 'fa-landmark'],
                ['name' => 'ICICI BANK', 'icon' => 'fa-shield-halved'],
                ['name' => 'kotak', 'icon' => 'fa-coins'],
                ['name' => 'SBI', 'icon' => 'fa-circle-dot'],
            ],
            'eligibility_title' => 'Eligibility Criteria',
            'eligibility_subtitle' => 'Check if you\'re eligible!',
            'eligibility_items' => [
                'Age: 21 – 65 Years',
                'Monthly Income: ₹15,000+',
                'Salaried / Self-Employed',
                'Good Credit Score',
            ],
            'detail_cta_title' => "Let's Build Your Dream Together!",
            'detail_cta_subtitle' => 'Fast approvals, transparent rates, and dedicated guidance at every step.',
            'footer_assist_title' => 'Instant Loan Assistance',
            'footer_assist_hours' => "Mon – Sat: 9:00 AM – 7:00 PM\nFast digital approval & expert guidance.",
        ];

        $setting->testimonials_data = [
            [
                'name' => 'Priya Sharma',
                'role' => 'Home Loan Customer',
                'rating' => 5,
                'quote' => 'Financia made my home loan process so easy! The team was supportive and the interest rate was the best I could find.',
                'comment' => 'Financia made my home loan process so easy! The team was supportive and the interest rate was the best I could find.',
                'avatar' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=300&auto=format&fit=crop',
            ],
            [
                'name' => 'Rahul Verma',
                'role' => 'Business Loan Customer',
                'rating' => 5,
                'quote' => 'Fast disbursal and completely transparent terms. Expanded my retail warehouse without any paperwork stress.',
                'comment' => 'Fast disbursal and completely transparent terms. Expanded my retail warehouse without any paperwork stress.',
                'avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=300&auto=format&fit=crop',
            ],
            [
                'name' => 'Ananya Iyer',
                'role' => 'Car Loan Customer',
                'rating' => 5,
                'quote' => 'Approved within hours at a great rate. The EMI calculator helped me pick the exact tenure for my budget.',
                'comment' => 'Approved within hours at a great rate. The EMI calculator helped me pick the exact tenure for my budget.',
                'avatar' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?q=80&w=300&auto=format&fit=crop',
            ],
            [
                'name' => 'Vikram Mehta',
                'role' => 'Personal Loan Customer',
                'rating' => 5,
                'quote' => 'Zero hidden charges and responsive support from application to disbursal. Truly a trustworthy partner.',
                'comment' => 'Zero hidden charges and responsive support from application to disbursal. Truly a trustworthy partner.',
                'avatar' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?q=80&w=300&auto=format&fit=crop',
            ],
        ];

        $setting->blogs_data = [
            [
                'id' => 1,
                'title' => '5 Smart Tips to Plan Your Home Loan',
                'category' => 'Home Loans',
                'date' => 'Apr 25, 2025',
                'author' => 'Financia Advisory',
                'image' => 'assets/website_builder/Templates/Finance/loan_home.jpg',
                'excerpt' => 'Improve your credit score, compare fixed vs floating rates, and choose the right EMI tenure before applying.',
                'content' => 'Planning a home loan starts with checking your credit score, budgeting a 20% down payment, and using our EMI calculator to balance monthly affordability with total interest.',
            ],
            [
                'id' => 2,
                'title' => 'How to Build a Stronger Financial Future',
                'category' => 'Financial Planning',
                'date' => 'Apr 20, 2025',
                'author' => 'Financia Advisory',
                'image' => 'assets/website_builder/Templates/Finance/about_building.jpg',
                'excerpt' => 'Simple habits for emergency savings, smart borrowing, and long-term wealth building.',
                'content' => 'Building long-term financial security relies on keeping your debt-to-income ratio healthy, automating savings, and choosing transparent credit products.',
            ],
            [
                'id' => 3,
                'title' => 'Business Loan vs Overdraft: Which Fits Your Growth?',
                'category' => 'Business Finance',
                'date' => 'Apr 15, 2025',
                'author' => 'Financia Advisory',
                'image' => 'assets/website_builder/Templates/Finance/loan_business.jpg',
                'excerpt' => 'Understand when a term business loan beats working capital credit for equipment and expansion.',
                'content' => 'Term business loans offer predictable EMIs for expansion and machinery, while flexible credit lines cover seasonal inventory spikes.',
            ],
        ];

        $setting->social_links = [
            'facebook' => 'https://facebook.com',
            'linkedin' => 'https://linkedin.com',
            'youtube' => 'https://youtube.com',
            'twitter' => 'https://x.com',
            'instagram' => 'https://instagram.com',
        ];

        $setting->enable_call_btn = true;
        $setting->call_phone_number = '1800-123-4567';
        $setting->enable_whatsapp_btn = true;
        $setting->whatsapp_number = '+911800123456';

        return $setting;
    }

    public function applyTemplateDefaults($templateType = 'digital_agency', $force = false): self
    {
        $templateType = strtolower(trim($templateType));
        if (in_array($templateType, ['interior', 'interiorcraft', 'interior_template', 'interior_agency'])) {
            $templateType = 'interior';
        } elseif (in_array($templateType, ['texigo', 'taxigo', 'texigo_agency', 'texigo_theme', 'taxi', 'tex'])) {
            $templateType = 'texigo';
        } elseif (in_array($templateType, ['construction', 'buildcraft', 'construction_agency', 'construction_theme', 'build'])) {
            $templateType = 'construction';
        } elseif (in_array($templateType, ['evently', 'evently_theme', 'event', 'events'])) {
            $templateType = 'evently';
        } elseif (in_array($templateType, ['real_estate', 'realestate', 'real-estate', 'elitenest', 'real_estate_theme', 'real_estate_agency'])) {
            $templateType = 'real_estate';
        } elseif (in_array($templateType, ['salon_spa', 'salon-spa', 'salonspa', 'salon', 'spa', 'glowstudio', 'salon_spa_theme'])) {
            $templateType = 'salon_spa';
        } elseif (in_array($templateType, ['gym_fitness', 'gym-fitness', 'gymfitness', 'gym', 'fitness', 'fitzone', 'gym_fitness_theme'])) {
            $templateType = 'gym_fitness';
        } elseif (in_array($templateType, ['doctor_clinic', 'doctor-clinic', 'doctorclinic', 'doctor', 'clinic', 'medical', 'healthcare', 'careplus', 'doctor_clinic_theme'])) {
            $templateType = 'doctor_clinic';
        } elseif (in_array($templateType, ['finance', 'financia', 'finance_theme', 'financial', 'loan', 'loans'])) {
            $templateType = 'finance';
        } elseif (in_array($templateType, ['digital_agency', 'agency', 'design_agency', 'agency_template'])) {
            $templateType = 'digital_agency';
        } else {
            $templateType = 'digital_agency';
        }

        $currentType = strtolower(trim($this->template_type ?? ''));
        if (in_array($currentType, ['interior', 'interiorcraft', 'interior_template', 'interior_agency'])) $currentType = 'interior';
        elseif (in_array($currentType, ['texigo', 'taxigo', 'texigo_agency', 'texigo_theme', 'taxi', 'tex'])) $currentType = 'texigo';
        elseif (in_array($currentType, ['construction', 'buildcraft', 'construction_agency', 'construction_theme', 'build'])) $currentType = 'construction';
        elseif (in_array($currentType, ['evently', 'evently_theme', 'event', 'events'])) $currentType = 'evently';
        elseif (in_array($currentType, ['real_estate', 'realestate', 'real-estate', 'elitenest', 'real_estate_theme', 'real_estate_agency'])) $currentType = 'real_estate';
        elseif (in_array($currentType, ['salon_spa', 'salon-spa', 'salonspa', 'salon', 'spa', 'glowstudio', 'salon_spa_theme'])) $currentType = 'salon_spa';
        elseif (in_array($currentType, ['gym_fitness', 'gym-fitness', 'gymfitness', 'gym', 'fitness', 'fitzone', 'gym_fitness_theme'])) $currentType = 'gym_fitness';
        elseif (in_array($currentType, ['doctor_clinic', 'doctor-clinic', 'doctorclinic', 'doctor', 'clinic', 'medical', 'healthcare', 'careplus', 'doctor_clinic_theme'])) $currentType = 'doctor_clinic';
        elseif (in_array($currentType, ['finance', 'financia', 'finance_theme', 'financial', 'loan', 'loans'])) $currentType = 'finance';
        elseif (in_array($currentType, ['digital_agency', 'agency', 'design_agency', 'agency_template'])) $currentType = 'digital_agency';

        // If not forced, heal theme defaults while strictly preserving user customizations!
        if (!$force) {
            $this->template_type = $templateType;
            if ($templateType !== 'digital_agency') {
                $this->healThemeDefaults($templateType);
            }
            return $this;
        }

        $dummy = self::resolveDummyInstance($templateType, $this->customer_id);

        $this->template_type = $templateType;

        // Synchronize site_title, email, and phone with the customer's actual business data
        if ($this->customer_id && \Illuminate\Support\Facades\Schema::hasTable('wb_customers')) {
            try {
                $cust = WbCustomer::find($this->customer_id);
                if ($cust) {
                    $compName = $cust->company_name ?: $cust->name;
                    if (!empty($compName) && (empty($this->site_title) || $this->site_title === 'DesignAGENCY' || $this->site_title === 'Digital Agency')) {
                        $this->site_title = $compName;
                    }
                    if (!empty($cust->email) && (empty($this->email) || $this->email === 'info@designagency.com')) {
                        $this->email = $cust->email;
                    }
                    if (!empty($cust->phone) && (empty($this->phone) || $this->phone === '+1 (234) 567-890')) {
                        $this->phone = $cust->phone;
                    }
                }
            } catch (\Throwable $ex) {}
        }
        if (empty($this->site_title) || $this->site_title === 'DesignAGENCY') {
            $this->site_title = $dummy->site_title ?? ($templateType === 'construction' ? 'BuildCraft Construction' : 'DesignAGENCY');
        }

        if (!$force) {
            // NEVER overwrite custom inputs unless forced
            if (empty($this->hero_badge))            $this->hero_badge            = $dummy->hero_badge;
            if (empty($this->hero_title))            $this->hero_title            = $dummy->hero_title;
            if (empty($this->hero_subtitle))         $this->hero_subtitle         = $dummy->hero_subtitle;
            if (empty($this->hero_image))            $this->hero_image            = $dummy->hero_image;
            if (empty($this->portfolio_hero_image))  $this->portfolio_hero_image  = $dummy->portfolio_hero_image ?? $dummy->hero_image;
            if (empty($this->about_hero_image))      $this->about_hero_image      = $dummy->about_hero_image;
            if (empty($this->contact_image))         $this->contact_image         = $dummy->contact_image;
            if (empty($this->header_logo))           $this->header_logo           = $dummy->header_logo;
            if (empty($this->footer_logo))           $this->footer_logo           = $dummy->footer_logo;
            if (empty($this->logo_type))             $this->logo_type             = $dummy->logo_type ?? 'image';
            if (empty($this->primary_btn_text))      $this->primary_btn_text      = $dummy->primary_btn_text;
            if (empty($this->primary_btn_url))       $this->primary_btn_url       = $dummy->primary_btn_url;
            if (empty($this->secondary_btn_text))    $this->secondary_btn_text    = $dummy->secondary_btn_text;
            if (empty($this->secondary_btn_url))     $this->secondary_btn_url     = $dummy->secondary_btn_url;
            if (empty($this->stats_data))            $this->stats_data            = $dummy->stats_data;
            if (empty($this->services_badge))        $this->services_badge        = $dummy->services_badge;
            if (empty($this->services_title))        $this->services_title        = $dummy->services_title;
            if (empty($this->services_subtitle))     $this->services_subtitle     = $dummy->services_subtitle;
            if (empty($this->services_data))         $this->services_data         = $dummy->services_data;
            if (empty($this->portfolio_badge))       $this->portfolio_badge       = $dummy->portfolio_badge;
            if (empty($this->portfolio_title))       $this->portfolio_title       = $dummy->portfolio_title;
            if (empty($this->portfolio_subtitle))    $this->portfolio_subtitle    = $dummy->portfolio_subtitle;
            if (empty($this->portfolio_data))        $this->portfolio_data        = $dummy->portfolio_data;
            if (empty($this->blogs_data) || self::isDefaultBlogPlaceholderForOtherTheme($templateType, $this->blogs_data)) $this->blogs_data = $dummy->blogs_data;
            if (empty($this->testimonials_data))     $this->testimonials_data     = $dummy->testimonials_data;
            if (empty($this->team_members_data))     $this->team_members_data     = $dummy->team_members_data;
            if (empty($this->about_hero_title))      $this->about_hero_title      = $dummy->about_hero_title;
            if (empty($this->about_hero_subtitle))   $this->about_hero_subtitle   = $dummy->about_hero_subtitle;
            if (empty($this->story_title))           $this->story_title           = $dummy->story_title;
            if (empty($this->story_text))            $this->story_text            = $dummy->story_text;
            if (empty($this->contact_title))         $this->contact_title         = $dummy->contact_title;
            if (empty($this->contact_subtitle))      $this->contact_subtitle      = $dummy->contact_subtitle;
            if (empty($this->footer_text))           $this->footer_text           = $dummy->footer_text;
            if (empty($this->top_announcement))      $this->top_announcement      = $dummy->top_announcement;
            if (empty($this->cta_banner_badge))      $this->cta_banner_badge      = $dummy->cta_banner_badge;
            if (empty($this->cta_banner_title))      $this->cta_banner_title      = $dummy->cta_banner_title;
            if (empty($this->cta_banner_subtitle))   $this->cta_banner_subtitle   = $dummy->cta_banner_subtitle;
            if (empty($this->cta_banner_btn_text))   $this->cta_banner_btn_text   = $dummy->cta_banner_btn_text;
            if (empty($this->cta_banner_btn_url))    $this->cta_banner_btn_url    = $dummy->cta_banner_btn_url;
            if (empty($this->cta_banner_image))      $this->cta_banner_image      = $dummy->cta_banner_image;
            if (empty($this->about_primary_btn_text))   $this->about_primary_btn_text   = $dummy->about_primary_btn_text;
            if (empty($this->about_primary_btn_url))    $this->about_primary_btn_url    = $dummy->about_primary_btn_url;
            if (empty($this->about_secondary_btn_text)) $this->about_secondary_btn_text = $dummy->about_secondary_btn_text;
            if (empty($this->about_secondary_btn_url))  $this->about_secondary_btn_url  = $dummy->about_secondary_btn_url;
            if (empty($this->mission_title))            $this->mission_title            = $dummy->mission_title;
            if (empty($this->mission_text))             $this->mission_text             = $dummy->mission_text;
            if (empty($this->vision_title))             $this->vision_title             = $dummy->vision_title;
            if (empty($this->vision_text))              $this->vision_text              = $dummy->vision_text;
            if (empty($this->values_title))             $this->values_title             = $dummy->values_title;
            if (empty($this->values_text))              $this->values_text              = $dummy->values_text;
            if (empty($this->helpline_title))           $this->helpline_title           = $dummy->helpline_title;
            if (empty($this->helpline_desc))            $this->helpline_desc            = $dummy->helpline_desc;
            if (empty($this->helpline_btn_text))        $this->helpline_btn_text        = $dummy->helpline_btn_text;
            if (empty($this->helpline_btn_url))         $this->helpline_btn_url         = $dummy->helpline_btn_url;
            if (empty($this->team_badge))               $this->team_badge               = $dummy->team_badge;
            if (empty($this->team_title))               $this->team_title               = $dummy->team_title;
            if (empty($this->team_subtitle))            $this->team_subtitle            = $dummy->team_subtitle;
            if (empty($this->contact_bullets_data))     $this->contact_bullets_data     = $dummy->contact_bullets_data;
        } else {
            // Overwrite all theme visual, textual, and layout content from target template dummy instance (for fresh demo setup or forced reset)
            $this->hero_badge            = $dummy->hero_badge;
            $this->hero_title            = $dummy->hero_title;
            $this->hero_subtitle         = $dummy->hero_subtitle;
            $this->hero_image            = $dummy->hero_image;
            $this->portfolio_hero_image  = $dummy->portfolio_hero_image ?? $dummy->hero_image;
            $this->about_hero_image      = $dummy->about_hero_image;
            $this->contact_image         = $dummy->contact_image;
            $this->header_logo           = $dummy->header_logo;
            $this->footer_logo           = $dummy->footer_logo;
            $this->logo_type             = $dummy->logo_type ?? 'image';
            $this->primary_btn_text      = $dummy->primary_btn_text;
            $this->primary_btn_url       = $dummy->primary_btn_url;
            $this->secondary_btn_text    = $dummy->secondary_btn_text;
            $this->secondary_btn_url     = $dummy->secondary_btn_url;
            $this->stats_data            = $dummy->stats_data;
            $this->services_badge        = $dummy->services_badge;
            $this->services_title        = $dummy->services_title;
            $this->services_subtitle     = $dummy->services_subtitle;
            $this->services_data         = $dummy->services_data;
            $this->portfolio_badge       = $dummy->portfolio_badge;
            $this->portfolio_title       = $dummy->portfolio_title;
            $this->portfolio_subtitle    = $dummy->portfolio_subtitle;
            $this->portfolio_data        = $dummy->portfolio_data;
            $this->blogs_data            = $dummy->blogs_data;
            $this->testimonials_data     = $dummy->testimonials_data;
            $this->team_members_data     = $dummy->team_members_data;
            $this->about_hero_title      = $dummy->about_hero_title;
            $this->about_hero_subtitle   = $dummy->about_hero_subtitle;
            $this->story_title           = $dummy->story_title;
            $this->story_text            = $dummy->story_text;
            $this->contact_title         = $dummy->contact_title;
            $this->contact_subtitle      = $dummy->contact_subtitle;
            $this->footer_text           = $dummy->footer_text;
            $this->top_announcement      = $dummy->top_announcement;
            $this->cta_banner_badge      = $dummy->cta_banner_badge;
            $this->cta_banner_title      = $dummy->cta_banner_title;
            $this->cta_banner_subtitle   = $dummy->cta_banner_subtitle;
            $this->cta_banner_btn_text   = $dummy->cta_banner_btn_text;
            $this->cta_banner_btn_url    = $dummy->cta_banner_btn_url;
            $this->cta_banner_image      = $dummy->cta_banner_image;
            $this->about_primary_btn_text   = $dummy->about_primary_btn_text;
            $this->about_primary_btn_url    = $dummy->about_primary_btn_url;
            $this->about_secondary_btn_text = $dummy->about_secondary_btn_text;
            $this->about_secondary_btn_url  = $dummy->about_secondary_btn_url;
            $this->mission_title            = $dummy->mission_title;
            $this->mission_text             = $dummy->mission_text;
            $this->vision_title             = $dummy->vision_title;
            $this->vision_text              = $dummy->vision_text;
            $this->values_title             = $dummy->values_title;
            $this->values_text              = $dummy->values_text;
            $this->helpline_title           = $dummy->helpline_title;
            $this->helpline_desc            = $dummy->helpline_desc;
            $this->helpline_btn_text        = $dummy->helpline_btn_text;
            $this->helpline_btn_url         = $dummy->helpline_btn_url;
            $this->team_badge               = $dummy->team_badge;
            $this->team_title               = $dummy->team_title;
            $this->team_subtitle            = $dummy->team_subtitle;
            $this->contact_bullets_data     = $dummy->contact_bullets_data;
        }

        if (!empty($dummy->construction_data) && (empty($this->construction_data) || $force)) {
            $this->construction_data = $dummy->construction_data;
        }

        if (!empty($dummy->real_estate_data) && (empty($this->real_estate_data) || $force)) {
            $this->real_estate_data = $dummy->real_estate_data;
        }

        if (!empty($dummy->salon_spa_data) && (empty($this->salon_spa_data) || $force)) {
            $this->salon_spa_data = $dummy->salon_spa_data;
        }

        if (!empty($dummy->gym_fitness_data) && (empty($this->gym_fitness_data) || $force)) {
            $this->gym_fitness_data = $dummy->gym_fitness_data;
        }

        if (!empty($dummy->doctor_clinic_data) && (empty($this->doctor_clinic_data) || $force)) {
            $this->doctor_clinic_data = $dummy->doctor_clinic_data;
        }

        if (!empty($dummy->finance_data) && (empty($this->finance_data) || $force)) {
            $this->finance_data = $dummy->finance_data;
        }

        if (!empty($dummy->fare_calculator_data) && (empty($this->fare_calculator_data) || $force)) {
            $this->fare_calculator_data = $dummy->fare_calculator_data;
        }

        if (!empty($dummy->trust_bar_data) && (empty($this->trust_bar_data) || $force)) {
            $this->trust_bar_data = $dummy->trust_bar_data;
        }

        return $this;
    }

    /**
     * Resolve the mobile hero banner image:
     * 1. Use custom uploaded mobile image if present.
     * 2. Else use pre-cropped mobile_<name>.jpg/.webp copy if present on disk.
     * 3. Else fall back to desktop path.
     */
    public static function resolveMobileHeroImage(?string $desktopPath, ?string $customMobilePath = null): string
    {
        $custom = trim((string) $customMobilePath);
        if ($custom !== '') {
            return $custom;
        }
        $desktop = trim((string) $desktopPath);
        if ($desktop !== '' && !str_starts_with($desktop, 'http://') && !str_starts_with($desktop, 'https://')) {
            $rel = ltrim($desktop, '/');
            $dir = pathinfo($rel, PATHINFO_DIRNAME);
            $stem = pathinfo($rel, PATHINFO_FILENAME);
            $ext = strtolower((string) pathinfo($rel, PATHINFO_EXTENSION));
            $mobileExt = ($ext === 'webp') ? 'webp' : 'jpg';
            $candidate = ($dir && $dir !== '.' ? $dir . '/' : '') . 'mobile_' . $stem . '.' . $mobileExt;
            if (file_exists(public_path($candidate))) {
                return $candidate;
            }
        }
        return $desktop;
    }
}
