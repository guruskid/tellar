Hi *{{ ucfirst($mailData['fName']) }} {{ ucfirst($mailData['lName']) }}*,

We're excited to inform you that a transfer has been made to your virtual account.

Transfer Details:
Transaction ID: {{ $mailData['transact'] }}
Amount: *@currency($mailData['amount'])*

You can now use the funds in your virtual account for various services. If you have any questions or need assistance, feel free to reach out to us.

