<!-- resources/views/emails/quotation_summary_text.blade.php -->
<p>Hello {{ $quotation->client->name ?? 'Customer' }},</p>
<p>Please find attached your quotation summary.</p>
<p>Thank you!</p>
