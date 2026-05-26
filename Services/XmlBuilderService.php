<?php

namespace AsusOrder\Services;

class XmlBuilderService
{
    public function build(array $order): string
    {
        $xml = new \SimpleXMLElement(
            '<?xml version="1.0" encoding="UTF-8"?><bestellung/>'
        );

        $xml->addChild(
            'kundennr',
            $order['customerNumber']
        );

        $xml->addChild(
            'empfaenger',
            '147'
        );

        foreach ($order['items'] as $item) {

            $artikel = $xml->addChild('artikel');

            $artikel->addChild(
                'artnr',
                $item['articleNumber']
            );

            $artikel->addChild(
                'benennung',
                htmlspecialchars($item['name'])
            );

            $artikel->addChild(
                'menge',
                (string)$item['quantity']
            );

            $artikel->addChild(
                'preisnetto',
                number_format($item['price'], 2, '.', '')
            );
        }

        return $xml->asXML();
    }
}
