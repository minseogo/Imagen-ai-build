<?php
class Auth {
    public static function getAccessToken($settings) {
        if (!empty($settings['accessToken'])) {
            return $settings['accessToken'];
        }

        return self::generateAccessToken($settings);
    }

    private static function generateAccessToken($settings) {

        // 서비스 계정 키를 통한 토큰 발급 (gcloud 필요)
        // if (!empty($settings['keyFile'])) {
        //     putenv("GOOGLE_APPLICATION_CREDENTIALS={$settings['keyFile']}");
        //     $cmd = "gcloud auth application-default print-access-token";
        //     $token = shell_exec($cmd);
        //     return trim($token);
        // }

        $keyFile = $settings['keyFile'];

        $json = json_decode(file_get_contents($keyFile), true);
        $header = base64_encode(json_encode(["alg" => "RS256", "typ" => "JWT"]));

        $now = time();
        $claims = [
            "iss" => $json['client_email'],
            "scope" => "https://www.googleapis.com/auth/cloud-platform",
            "aud" => "https://oauth2.googleapis.com/token",
            "exp" => $now + 3600,
            "iat" => $now
        ];
        $payload = base64_encode(json_encode($claims));

        $signature = '';
        openssl_sign("$header.$payload", $signature, $json['private_key'], "sha256WithRSAEncryption");
        $jwt = "$header.$payload." . base64_encode($signature);

        $post = [
            "grant_type" => "urn:ietf:params:oauth:grant-type:jwt-bearer",
            "assertion" => $jwt
        ];

        $ch = curl_init("https://oauth2.googleapis.com/token");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post));
        $res = curl_exec($ch);
        curl_close($ch);

        $res = json_decode($res, true);

        return $res['access_token'] ?? null;
    }
}
