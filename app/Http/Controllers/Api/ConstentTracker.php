<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use DB;
use App\Http\Controllers\Controller;


class ConstentTracker extends Controller
{
    // public function store(Request $request)
    // {
    //     DB::beginTransaction();
    //     try {
    //         // 1️⃣ Store main log
    //         $logId = DB::table('consent_logs')->insertGetId([
    //             'browser_id' => $request->input('browserId'),
    //             'website' => $request->input('website'),
    //             'page_title' => $request->input('pageTitle'),
    //             'page_url' => $request->input('pageUrl'),
    //             'site_path' => $request->input('sitePath'),
    //             'timestamp' => $request->input('timestamp')
    //                 ? date('Y-m-d H:i:s', strtotime($request->input('timestamp')))
    //                 : null,
    //             'action_type' => $request->input('actionType'),
    //             'consent_action' => $request->input('consentAction'),
    //             'public_ip' => $request->input('publicIP'),
    //             'language' => $request->input('language'),
    //             'user_agent' => $request->input('userAgent'),
    //             'platform' => $request->input('platform'),
    //             'screen_resolution' => $request->input('screenResolution'),
    //             'viewport_size' => $request->input('viewportSize'),
    //             'cookies_enabled' => $request->input('cookiesEnabled'),
    //             'summary' => json_encode($request->input('summary')),
    //             'created_at' => now(),
    //             'updated_at' => now()
    //         ]);

    //         // 2️⃣ Userinfo
    //         $userinfo = $request->input('userinfo', []);
    //         if (!empty($userinfo)) {
    //             DB::table('consent_userinfo')->insert([
    //                 'consent_log_id' => $logId,
    //                 'email' => $userinfo['email'] ?? null,
    //                 'email_verified' => $userinfo['email_verified'] ?? null,
    //                 'family_name' => $userinfo['family_name'] ?? null,
    //                 'given_name' => $userinfo['given_name'] ?? null,
    //                 'name' => $userinfo['name'] ?? null,
    //                 'picture' => $userinfo['picture'] ?? null,
    //                 'sub' => $userinfo['sub'] ?? null,
    //             ]);
    //         }

    //         // 3️⃣ Cookies
    //         $cookies = $request->input('cookies', []);
    //         foreach (['before', 'after', 'added', 'deleted', 'modified'] as $type) {
    //             if (isset($cookies[$type])) {
    //                 foreach ($cookies[$type] as $cookie) {
    //                     DB::table('consent_cookies')->insert([
    //                         'consent_log_id' => $logId,
    //                         'type' => $type,
    //                         'cookie_data' => json_encode($cookie),
    //                     ]);
    //                 }
    //             }
    //         }

    //         // 4️⃣ Local Storage
    //         $localStorage = $request->input('localStorage', []);
    //         foreach (['before', 'after', 'diffs'] as $type) {
    //             if (isset($localStorage[$type])) {
    //                 DB::table('consent_local_storage')->insert([
    //                     'consent_log_id' => $logId,
    //                     'type' => $type,
    //                     'storage_data' => json_encode($localStorage[$type]),
    //                 ]);
    //             }
    //         }

    //         // 5️⃣ Session Storage
    //         $sessionStorage = $request->input('sessionStorage', []);
    //         foreach (['before', 'after', 'diffs'] as $type) {
    //             if (isset($sessionStorage[$type])) {
    //                 DB::table('consent_session_storage')->insert([
    //                     'consent_log_id' => $logId,
    //                     'type' => $type,
    //                     'storage_data' => json_encode($sessionStorage[$type]),
    //                 ]);
    //             }
    //         }

    //         // 6️⃣ Banners
    //         $banners = $request->input('bannersPreview', []);
    //         foreach ($banners as $banner) {
    //             DB::table('consent_banners')->insert([
    //                 'consent_log_id' => $logId,
    //                 'banner_text' => $banner,
    //             ]);
    //         }

    //         DB::commit();
    //         return response()->json(['success' => true, 'message' => 'Consent log stored successfully']);
    //     } catch (\Exception $e) {
    //         DB::rollback();
    //         return response()->json(['success' => false, 'message' => $e->getMessage()]);
    //     }
    // }

    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            // 1️⃣ Store main log
            $logId = DB::table('consent_logs')->insertGetId([
                'browser_id' => $request->input('browserId'),
                'website' => $request->input('website'),
                'page_title' => $request->input('pageTitle'),
                'page_url' => $request->input('pageUrl'),
                'site_path' => $request->input('sitePath'),
                'timestamp' => $request->input('timestamp')
                    ? date('Y-m-d H:i:s', strtotime($request->input('timestamp')))
                    : null,
                'action_type' => $request->input('actionType'),
                'consent_action' => $request->input('consentAction'),
                'public_ip' => $request->input('publicIP'),
                'language' => $request->input('language'),
                'user_agent' => $request->input('userAgent'),
                'platform' => $request->input('platform'),
                'screen_resolution' => $request->input('screenResolution'),
                'viewport_size' => $request->input('viewportSize'),
                'cookies_enabled' => $request->input('cookiesEnabled'),
                'summary' => json_encode($request->input('summary')),
                'created_at' => now(),
                'updated_at' => now()
            ]);

            // 2️⃣ Userinfo
            $userinfo = $request->input('userinfo', []);
            if (!empty($userinfo)) {
                DB::table('consent_userinfo')->insert([
                    'consent_log_id' => $logId,
                    'email' => $userinfo['email'] ?? null,
                    'email_verified' => $userinfo['email_verified'] ?? null,
                    'family_name' => $userinfo['family_name'] ?? null,
                    'given_name' => $userinfo['given_name'] ?? null,
                    'name' => $userinfo['name'] ?? null,
                    'picture' => $userinfo['picture'] ?? null,
                    'sub' => $userinfo['sub'] ?? null,
                ]);
            }

            // 3️⃣ Cookies
            $cookies = $request->input('cookies', []);
            foreach (['before', 'after', 'added', 'deleted', 'modified'] as $type) {
                if (isset($cookies[$type])) {
                    foreach ($cookies[$type] as $cookie) {
                        DB::table('consent_cookies')->insert([
                            'consent_log_id' => $logId,
                            'type' => $type,
                            'cookie_data' => json_encode($cookie),
                        ]);
                    }
                }
            }

            // 4️⃣ Local Storage
            $localStorage = $request->input('localStorage', []);
            foreach (['before', 'after', 'diffs'] as $type) {
                if (isset($localStorage[$type])) {
                    DB::table('consent_local_storage')->insert([
                        'consent_log_id' => $logId,
                        'type' => $type,
                        'storage_data' => json_encode($localStorage[$type]),
                    ]);
                }
            }

            // 5️⃣ Session Storage
            $sessionStorage = $request->input('sessionStorage', []);
            foreach (['before', 'after', 'diffs'] as $type) {
                if (isset($sessionStorage[$type])) {
                    DB::table('consent_session_storage')->insert([
                        'consent_log_id' => $logId,
                        'type' => $type,
                        'storage_data' => json_encode($sessionStorage[$type]),
                    ]);
                }
            }

            // 6️⃣ Banners
            $banners = $request->input('bannersPreview', []);
            foreach ($banners as $banner) {
                DB::table('consent_banners')->insert([
                    'consent_log_id' => $logId,
                    'banner_text' => $banner,
                ]);
            }

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Consent log stored successfully']);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
    

    public function getById($id)
    {
        try {
            // 1️⃣ Main log
            $mainLog = DB::table('consent_logs')->where('id', $id)->first();
            if (!$mainLog) {
                return response()->json(['success' => false, 'message' => 'Consent log not found']);
            }

            // 2️⃣ Userinfo
            $userinfo = DB::table('consent_userinfo')
                ->where('consent_log_id', $id)
                ->first();

            // 3️⃣ Cookies
            $cookies = DB::table('consent_cookies')
                ->where('consent_log_id', $id)
                ->get()
                ->groupBy('type')
                ->map(function ($group) {
                    return $group->map(function ($item) {
                        return json_decode($item->cookie_data, true);
                    })->values();
                });

            // 4️⃣ Local Storage
            $localStorage = DB::table('consent_local_storage')
                ->where('consent_log_id', $id)
                ->get()
                ->mapWithKeys(function ($item) {
                    return [$item->type => json_decode($item->storage_data, true)];
                });

            // 5️⃣ Session Storage
            $sessionStorage = DB::table('consent_session_storage')
                ->where('consent_log_id', $id)
                ->get()
                ->mapWithKeys(function ($item) {
                    return [$item->type => json_decode($item->storage_data, true)];
                });

            // 6️⃣ Banners
            $bannersPreview = DB::table('consent_banners')
                ->where('consent_log_id', $id)
                ->pluck('banner_text');

            // 7️⃣ Combine all
            $fullData = [
                'mainLog' => $mainLog,
                'userinfo' => $userinfo,
                'cookies' => $cookies,
                'localStorage' => $localStorage,
                'sessionStorage' => $sessionStorage,
                'bannersPreview' => $bannersPreview
            ];

            return response()->json(['success' => true, 'data' => $fullData]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
}
