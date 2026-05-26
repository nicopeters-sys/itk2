<?php

namespace AsusOrder\Services;

class OrderExportService
{
    public function export(array $order): string
    {
        $xmlBuilder = new XmlBuilderService();

        $xml = $xmlBuilder->build($order);

        $api = new ContinueApiService();

        return $api->send($xml);
    }
}
