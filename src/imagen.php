<?php
class Imagen {
    private $settings;
    private $token;

    public function __construct($settings, $token) {
        $this->settings = $settings;
        $this->token = $token;
    }

    public function generate($prompt) {
        $url = sprintf(
            "https://%s-aiplatform.googleapis.com/v1/projects/%s/locations/%s/publishers/google/models/%s:predict",
            $this->settings['location'],
            $this->settings['projectId'],
            $this->settings['location'],
            $this->settings['model']
        );

        $data = [
            "instances" => [["prompt" => $prompt]],
            "parameters" => [
                "sampleCount" => 1,
                "size" => "512x512"
            ]
        ];

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: Bearer {$this->token}",
            "Content-Type: application/json"
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

        $response = curl_exec($ch);
        if ($response === false) {
            return ["error" => curl_error($ch)];
        }
        curl_close($ch);

        return json_decode($response, true);
    }
}
