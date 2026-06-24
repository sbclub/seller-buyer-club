<?php

namespace App\Enums;

enum ManufacturerDocumentType: string
{
    case GstCertificate = 'gst_certificate';
    case PanCard = 'pan_card';
    case BusinessRegistration = 'business_registration';
    case CancelledCheque = 'cancelled_cheque';
    case AddressProof = 'address_proof';
    case FactoryImage = 'factory_image';

    public function label(): string
    {
        return match ($this) {
            self::GstCertificate => 'GST Certificate',
            self::PanCard => 'PAN Card',
            self::BusinessRegistration => 'Business Registration',
            self::CancelledCheque => 'Cancelled Cheque',
            self::AddressProof => 'Address Proof',
            self::FactoryImage => 'Factory Image',
        };
    }

    /**
     * @return list<string>
     */
    public static function singleUploadTypes(): array
    {
        return [
            self::GstCertificate->value,
            self::PanCard->value,
            self::BusinessRegistration->value,
            self::CancelledCheque->value,
            self::AddressProof->value,
        ];
    }
}
