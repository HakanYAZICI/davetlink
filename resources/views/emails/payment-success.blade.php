@extends('emails.layout')

@section('content')
<h1>Ödemeniz Başarıyla Alındı! 🎉</h1>

<p>Merhaba <strong>{{ $user->name }}</strong>,</p>

<p>DavetLink <strong>{{ $product->name ?? 'paket' }}</strong> paketinizi satın aldığınız için teşekkür ederiz!</p>

<div class="info-box">
    <h3>📋 Sipariş Detayları</h3>
    <p><strong>Paket:</strong> {{ $product->name ?? 'Paket' }}</p>
    <p><strong>Tutar:</strong> {{ number_format($payment->amount, 2) }} ₺</p>
    <p><strong>Sipariş No:</strong> #{{ $payment->provider_reference }}</p>
    <p><strong>Tarih:</strong> {{ $payment->created_at->format('d.m.Y H:i') }}</p>
</div>

<p>Artık davetiyenizi oluşturabilir ve misafirlerinizle paylaşabilirsiniz.</p>

<center>
    <a href="{{ route('dashboard') }}" class="button">Dashboard'a Git</a>
</center>

@if($product && $product->features)
<p><strong>Paketinize dahil özellikler:</strong></p>
<ul style="color: #4b5563; padding-left: 20px;">
    @foreach($product->features as $feature)
        <li>{{ $feature }}</li>
    @endforeach
</ul>
@endif

<p style="margin-top: 30px;">Herhangi bir sorunuz olursa bizimle iletişime geçebilirsiniz:</p>
<p>📧 Email: destek@davetlink.tr<br>
💬 WhatsApp: [WhatsApp numaranız]</p>

<p>İyi günler dileriz,<br>
<strong>DavetLink Ekibi</strong></p>
@endsection
