<?php

namespace Database\Seeders;

use App\Models\AddressCode;
use Illuminate\Database\Seeder;

class AddressCodeSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['NG-FC-AMAC-4K7Q', 'Federal Capital Territory', 'Abuja Municipal Area Council', 'Ward 1', 'Central Business District', 'Constitution Avenue'],
            ['NG-FC-AMAC-8M2P', 'Federal Capital Territory', 'Abuja Municipal Area Council', 'Garki Ward', 'Garki', 'Ahmadu Bello Way'],
            ['NG-FC-AMAC-2T9L', 'Federal Capital Territory', 'Abuja Municipal Area Council', 'Wuse Ward', 'Wuse 2', 'Ademola Adetokunbo Crescent'],
            ['NG-FC-AMAC-7R3D', 'Federal Capital Territory', 'Abuja Municipal Area Council', 'Maitama Ward', 'Maitama', 'Aguiyi Ironsi Street'],
            ['NG-FC-AMAC-5W8N', 'Federal Capital Territory', 'Abuja Municipal Area Council', 'Asokoro Ward', 'Asokoro', 'Yakubu Gowon Crescent'],
            ['NG-FC-AMAC-9B4H', 'Federal Capital Territory', 'Abuja Municipal Area Council', 'Gwarinpa Ward', 'Gwarinpa Estate', '3rd Avenue'],
            ['NG-FC-AMAC-6C1V', 'Federal Capital Territory', 'Abuja Municipal Area Council', 'Jabi Ward', 'Jabi', 'Jabi Lake Road'],
            ['NG-FC-AMAC-3F7S', 'Federal Capital Territory', 'Abuja Municipal Area Council', 'Utako Ward', 'Utako', 'Utako Market Road'],
            ['NG-FC-AMAC-1D6G', 'Federal Capital Territory', 'Abuja Municipal Area Council', 'Lugbe Ward', 'Lugbe', 'Airport Road'],
            ['NG-FC-BWR-8J5A', 'Federal Capital Territory', 'Bwari Area Council', 'Kubwa Ward', 'Kubwa', 'Gado Nasko Road'],
            ['NG-LA-IKE-4P2M', 'Lagos', 'Ikeja', 'Ikeja GRA', 'Ikeja GRA', 'Oduduwa Crescent'],
            ['NG-LA-IKE-7N9X', 'Lagos', 'Ikeja', 'Allen Ward', 'Allen', 'Allen Avenue'],
            ['NG-LA-ETI-2Q8R', 'Lagos', 'Eti-Osa', 'Lekki Phase 1', 'Lekki Phase 1', 'Admiralty Way'],
            ['NG-LA-ETI-6V3K', 'Lagos', 'Eti-Osa', 'Victoria Island', 'Victoria Island', 'Akin Adesola Street'],
            ['NG-LA-ETI-9H4T', 'Lagos', 'Eti-Osa', 'Ikoyi', 'Ikoyi', 'Kingsway Road'],
            ['NG-LA-SUR-5M1B', 'Lagos', 'Surulere', 'Surulere Ward', 'Surulere', 'Bode Thomas Street'],
            ['NG-LA-ALI-3R7C', 'Lagos', 'Alimosho', 'Egbeda Ward', 'Egbeda', 'Idimu Road'],
            ['NG-LA-LMP-8T2W', 'Lagos', 'Lagos Mainland', 'Yaba Ward', 'Yaba', 'Herbert Macaulay Way'],
            ['NG-KN-KMC-2L6D', 'Kano', 'Kano Municipal', 'Sabon Gari Ward', 'Sabon Gari', 'France Road'],
            ['NG-KN-NAS-7Y3F', 'Kano', 'Nassarawa', 'Nassarawa GRA', 'Nassarawa GRA', 'Court Road'],
            ['NG-KN-TAR-4H9J', 'Kano', 'Tarauni', 'Tarauni Ward', 'Tarauni', 'Zoo Road'],
            ['NG-KN-FAG-6W1P', 'Kano', 'Fagge', 'Fagge Ward', 'Fagge', 'Ibrahim Dabo Road'],
            ['NG-RV-PHC-3N8L', 'Rivers', 'Port Harcourt', 'Old GRA Ward', 'Old GRA', 'Aba Road'],
            ['NG-RV-PHC-9C4Q', 'Rivers', 'Port Harcourt', 'Diobu Ward', 'Diobu', 'Ikwerre Road'],
            ['NG-RV-OBA-5D7M', 'Rivers', 'Obio/Akpor', 'Rumuokoro Ward', 'Rumuokoro', 'East-West Road'],
            ['NG-RV-ELE-1J3S', 'Rivers', 'Eleme', 'Akpajo Ward', 'Akpajo', 'Refinery Road'],
            ['NG-EN-ENN-4G9B', 'Enugu', 'Enugu North', 'Independence Layout', 'Independence Layout', 'Zik Avenue'],
            ['NG-EN-ENN-8P2R', 'Enugu', 'Enugu North', 'New Haven', 'New Haven', 'Chime Avenue'],
            ['NG-EN-ENS-6K5T', 'Enugu', 'Enugu South', 'Uwani Ward', 'Uwani', 'Agbani Road'],
            ['NG-OY-IBN-2M7Q', 'Oyo', 'Ibadan North', 'Bodija Ward', 'Bodija', 'Awolowo Avenue'],
            ['NG-OY-IBN-7V1H', 'Oyo', 'Ibadan North', 'Agodi Ward', 'Agodi', 'Obafemi Awolowo Way'],
            ['NG-OY-IBS-3B8N', 'Oyo', 'Ibadan South-West', 'Ring Road Ward', 'Ring Road', 'Queen Elizabeth Road'],
            ['NG-OY-EGB-9F4L', 'Oyo', 'Egbeda', 'Alakia Ward', 'Alakia', 'Iwo Road'],
            ['NG-KD-KDN-5T2C', 'Kaduna', 'Kaduna North', 'Ungwan Rimi', 'Ungwan Rimi', 'Sultan Road'],
            ['NG-KD-KDN-8R6V', 'Kaduna', 'Kaduna North', 'Malali Ward', 'Malali', 'Katsina Road'],
            ['NG-KD-KDS-4P3J', 'Kaduna', 'Kaduna South', 'Barnawa Ward', 'Barnawa', 'Yakubu Avenue'],
            ['NG-AN-AWS-6D9W', 'Anambra', 'Awka South', 'Awka GRA', 'Awka GRA', 'Zik Avenue'],
            ['NG-AN-ONN-2H5Y', 'Anambra', 'Onitsha North', 'Onitsha GRA', 'Onitsha GRA', 'Awka Road'],
            ['NG-AN-NNN-7C1F', 'Anambra', 'Nnewi North', 'Nnewi Ward', 'Nnewi', 'Igwe Orizu Road'],
            ['NG-DE-WRS-3L8K', 'Delta', 'Warri South', 'Warri GRA', 'Warri GRA', 'Effurun-Sapele Road'],
            ['NG-DE-UVW-9Q4B', 'Delta', 'Uvwie', 'Effurun Ward', 'Effurun', 'Airport Road'],
            ['NG-PL-JOS-5N2M', 'Plateau', 'Jos North', 'Rayfield Ward', 'Rayfield', 'Bukuru Expressway'],
            ['NG-PL-JOS-1V6T', 'Plateau', 'Jos North', 'Jos GRA', 'Jos GRA', 'Rwang Pam Street'],
        ];

        foreach ($rows as [$code, $state, $lga, $ward, $area, $street]) {
            AddressCode::updateOrCreate(['code' => $code], [
                'state' => $state,
                'lga' => $lga,
                'ward' => $ward,
                'area' => $area,
                'street' => $street,
            ]);
        }
    }
}
