<?php

namespace Core\HttpClients;

use PHPUnit\Framework\TestCase;
use QuickBooksOnline\API\Core\CoreConstants;
use QuickBooksOnline\API\Core\HttpClients\BaseCurl;
use QuickBooksOnline\API\Core\HttpClients\CurlHttpClient;

class CurlHttpClientTest extends TestCase {

    private function curlOptions($verifySSL) {
        $options = null;
        $baseCurl = $this->getMockBuilder(BaseCurl::class)
            ->disableOriginalConstructor()
            ->getMock();
        $baseCurl->method('isCurlSet')->willReturn(true);
        $baseCurl->method('setupCurlOptArray')->willReturnCallback(function (array $opts) use (&$options) {
            $options = $opts;
        });

        $client = new CurlHttpClient($baseCurl);
        $client->prepareRequest('https://quickbooks.api.intuit.com/v3/company/1/query', 'GET', ['Accept' => 'application/json'], null, null, $verifySSL);
        return $options;
    }

    public function testHostnameIsVerifiedWhenVerifySslIsFalse() {
        $options = $this->curlOptions(false);
        static::assertTrue($options[CURLOPT_SSL_VERIFYPEER]);
        static::assertSame(2, $options[CURLOPT_SSL_VERIFYHOST]);
        static::assertArrayNotHasKey(CURLOPT_CAINFO, $options);
    }

    public function testVerifySslTrueUsesTheBundledCaFile() {
        $options = $this->curlOptions(true);
        static::assertTrue($options[CURLOPT_SSL_VERIFYPEER]);
        static::assertSame(2, $options[CURLOPT_SSL_VERIFYHOST]);
        static::assertSame(CoreConstants::getCertPath(), $options[CURLOPT_CAINFO]);
    }
}
