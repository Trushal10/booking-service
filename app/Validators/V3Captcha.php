<?php

namespace App\Validators;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

class V3Captcha
{
    /**
     * @throws GuzzleException
     */
    public function validate($attribute, $value, $parameters, $validator): bool
    {
        $client = new Client;
        $remoteIp = $_SERVER['REMOTE_ADDR'];
        $response = $client->post(
            config('services.recaptcha.url'),
            [
                'form_params' => [
                    'secret' => config('services.recaptcha.v3-recaptcha-secret-key'),
                    'response' => $value,
                    'remoteip' => $remoteIp,
                ],
            ]
        );
        $body = json_decode((string) $response->getBody());

        if (! $body->success) {
            return false;
        }

        if ($body->score >= 0.5) {
            return true;
        } else {
            return false;
        }
    }
}
