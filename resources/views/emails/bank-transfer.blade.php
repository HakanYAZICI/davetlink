@extends('emails.layout')

@section('content')
<h1>Havale / EFT Bilgileri 🏦</h1>

<p>Merhaba <strong>{{ $user->name }}</strong>,</p>

<p>{{ $product->name }} paketi için havale/EFT ödeme yöntemini seçtiğiniz için teşekkür ederiz.</p>

<div class="info-box" style="background-color: #eff6ff; border-color: #3b82f6;">
    <h3 style="color: #1e40af;">💳 Ödeme Bilgileri</h3>
    <p><strong>Banka:</strong> Ziraat Bankası</p>
    <p><strong>Alıcı:</strong> DavetLink Teknoloji A.Ş.</p>
    <p><strong>IBAN:</strong> <span style="font-family: monospace; font-size: 14px;">TR12 3456 7890 1234 5678 9012 34</span></p>
    <p><strong>Tutar:</strong> {{ number_format($amount, 2) }} ₺</p>
    <p style="margin-top: 15px; color: #d97706; font-weight: 600;">⚠️ Açıklama kısmına mutlaka telefon numaranızı yazınız!</p>
</div>

<p><strong>Ödeme Sonrası:</strong></p>
<ol style="color: #4b5563;">
    <li>Ödemenizi yaptıktan sonra bize WhatsApp veya email ile dekont gönderin</li>
    <li>Ödemeniz onaylandıktan sonra (1-2 iş günü içinde) hesabınız aktifleştirilecektir</li>
    <li>Aktifleşme bildirimi email ile gönderilecektir</li>
</ol>

<div class="info-box">
    <h3>📦 Sipariş Detayları</h3>
    <p><strong>Paket:</strong> {{ $product->name }}</p>
    <p><strong>Tutar:</strong> {{ number_format($amount, 2) }} ₺</p>
</div>

<p style="margin-top: 30px;">Dekont göndermek için:</p>
<p>📧 Email: destek@davetlink.tr<br>
💬 WhatsApp: [WhatsApp numaranız]</p>

<p>Teşekkür ederiz,<br>
<strong>DavetLink Ekibi</strong></p>
@endsection
