const { BakongKHQR, khqrData, MerchantInfo } = require('bakong-khqr');
const QRCode = require('qrcode');

async function main() {
    const input = JSON.parse(process.argv[2] || '{}');
    const optionalData = {
        currency: input.currency === 'KHR' ? khqrData.currency.khr : khqrData.currency.usd,
        amount: Number(input.amount),
        billNumber: input.bill_number,
        storeLabel: input.store_label,
        terminalLabel: input.terminal_label,
        expirationTimestamp: Number(input.expiration_timestamp),
        merchantCategoryCode: input.merchant_category_code,
    };
    const merchantInfo = new MerchantInfo(
        input.account_id,
        input.merchant_name,
        input.merchant_city,
        Number(input.merchant_id),
        input.acquiring_bank,
        optionalData,
    );
    const response = new BakongKHQR().generateMerchant(merchantInfo);

    if (response.status.code !== 0 || !response.data?.qr || !response.data?.md5) {
        throw new Error(response.status.message || 'Bakong KHQR generation failed.');
    }

    const svg = await QRCode.toString(response.data.qr, {
        type: 'svg',
        errorCorrectionLevel: 'M',
        margin: 2,
    });

    process.stdout.write(JSON.stringify({
        status: response.status,
        data: {
            qr: response.data.qr,
            md5: response.data.md5,
            svg,
        },
    }));
}

main().catch((error) => {
    process.stderr.write(String(error?.message || error));
    process.exit(1);
});
