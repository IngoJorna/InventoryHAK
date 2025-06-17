<?php

namespace Database\Seeders;

use App\Models\InventoryItem;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class InventoryItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            [
                'name' => 'HDMI Cable 2m',
                'category' => 'A/V',
                'type' => 'Cable',
                'location' => 'Box A',
                'amount' => 5,
                'description' => 'High-speed HDMI cable supporting 4K resolution at 60Hz. Gold-plated connectors for enhanced signal quality.',
                'picture' => 'images/hdmi-cable.jpg',
            ],
            [
                'name' => 'USB-C Hub',
                'category' => 'A/V',
                'type' => 'Device',
                'location' => 'Box B',
                'amount' => 3,
                'description' => '7-in-1 USB-C hub with HDMI, USB 3.0 ports, SD card reader, and USB-C PD charging.',
                'picture' => 'images/usb-c-hub.jpg',
            ],
            [
                'name' => 'Power Strip 6-outlet',
                'category' => 'Power',
                'type' => 'Device',
                'location' => 'Box C',
                'amount' => 2,
                'description' => 'Surge-protected power strip with 6 outlets and 2 USB charging ports. 15A capacity.',
                'picture' => 'images/power-strip.jpg',
            ],
            [
                'name' => 'Extension Cord 10m',
                'category' => 'Power',
                'type' => 'Cable',
                'location' => 'Box A',
                'amount' => 4,
                'description' => 'Heavy-duty outdoor extension cord rated for 15A. Weather-resistant construction.',
                'picture' => 'images/extension-cord.jpg',
            ],
            [
                'name' => 'Laptop Stand',
                'category' => 'General',
                'type' => 'Accessory',
                'location' => 'Box B',
                'amount' => 6,
                'description' => 'Adjustable aluminum laptop stand with heat dissipation design. Fits laptops 11-17 inches.',
                'picture' => 'images/laptop-stand.jpg',
            ],
            [
                'name' => 'Wireless Mouse',
                'category' => 'General',
                'type' => 'Device',
                'location' => 'Box A',
                'amount' => 8,
                'description' => 'Ergonomic wireless optical mouse with 2.4GHz connectivity. 1600 DPI resolution.',
                'picture' => 'images/wireless-mouse.jpg',
            ],
            [
                'name' => 'Screen Cleaner Kit',
                'category' => 'General',
                'type' => 'Accessory',
                'location' => 'Box C',
                'amount' => 10,
                'description' => 'Professional screen cleaning kit with microfiber cloth and alcohol-free cleaning solution.',
                'picture' => 'images/screen-cleaner.jpg',
            ],
            [
                'name' => 'USB Cable A to B',
                'category' => 'General',
                'type' => 'Cable',
                'location' => 'Box A',
                'amount' => 7,
                'description' => 'Standard USB 2.0 cable Type A to Type B. 2-meter length, ideal for printers and scanners.',
                'picture' => 'images/usb-a-b-cable.jpg',
            ],
            [
                'name' => 'Audio Splitter',
                'category' => 'A/V',
                'type' => 'Accessory',
                'location' => 'Box B',
                'amount' => 5,
                'description' => '3.5mm audio splitter allowing two headphones to connect to one audio source.',
                'picture' => 'images/audio-splitter.jpg',
            ],
            [
                'name' => 'USB Wall Charger',
                'category' => 'Power',
                'type' => 'Accessory',
                'location' => 'Box C',
                'amount' => 12,
                'description' => 'Dual-port USB wall charger with smart charging technology. 2.4A total output.',
                'picture' => 'images/usb-wall-charger.jpg',
            ],
            [
                'name' => 'Ethernet Cable Cat6',
                'category' => 'General',
                'type' => 'Cable',
                'location' => 'Box A',
                'amount' => 8,
                'description' => 'Category 6 Ethernet cable, 5-meter length. Supports Gigabit speeds up to 1000 Mbps.',
                'picture' => 'images/ethernet-cable.jpg',
            ],
            [
                'name' => 'Webcam HD 1080p',
                'category' => 'A/V',
                'type' => 'Device',
                'location' => 'Box B',
                'amount' => 4,
                'description' => 'Full HD 1080p webcam with built-in microphone and auto-focus. USB plug-and-play.',
                'picture' => 'images/webcam-hd.jpg',
            ],
        ];

        foreach ($items as $item) {
            InventoryItem::create($item);
        }

        $hdmiCable = InventoryItem::where('name', 'HDMI Cable 2m')->first();
        $usbHub = InventoryItem::where('name', 'USB-C Hub')->first();
        $laptopStand = InventoryItem::where('name', 'Laptop Stand')->first();
        $webcam = InventoryItem::where('name', 'Webcam HD 1080p')->first();

        if ($hdmiCable && $usbHub) {
            $hdmiCable->linkedItems()->attach($usbHub->id);
        }
        
        if ($laptopStand && $webcam) {
            $laptopStand->linkedItems()->attach($webcam->id);
        }
        
        if ($usbHub && $laptopStand) {
            $usbHub->linkedItems()->attach($laptopStand->id);
        }
    }
}
