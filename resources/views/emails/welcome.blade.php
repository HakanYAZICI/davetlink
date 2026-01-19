@extends('emails.layout')

@section('content')
<h1>DavetLink'e Hoş Geldiniz! 💕</h1>

<p>Merhaba <strong>{{ $user->name }}</strong>,</p>

<p>DavetLink ailesine katıldığınız için çok mutluyuz! Artık hayatınızın en özel anları için unutulmaz dijital davetiyeler oluşturabilirsiniz.</p>

<div class="info-box">
    <h3>🚀 İlk Adımlar</h3>
    <p><strong>1.</strong> Dashboard'a giriş yapın</p>
    <p><strong>2.</strong> Davetiyenizi özelleştirin</p>
    <p><strong>3.</strong> Misafirlerinizle paylaşın</p>
    <p><strong>4.</strong> RSVP'leri takip edin</p>
</div>

<center>
    <a href="{{ route('dashboard') }}" class="button">Davetiyemi Oluştur</a>
</center>

<p style="margin-top: 30px;"><strong>Mevcut Paketiniz:</strong> {{ ucfirst($user->plan_slug) }}</p>

<p>DavetLink ile neler yapabilirsiniz:</p>
<ul style="color: #4b5563; padding-left: 20px;">
    <li>📱 Mobil uyumlu modern davetiye tasarımları</li>
    <li>💌 Kolayca misafir davet etme ve RSVP toplama</li>
    <li>📸 Etkinlik fotoğraflarını albümde paylaşma</li>
    <li>📊 Katılımcı analitikleri</li>
    <li>🎁 Hediye listesi ve çiçek gönderme</li>
</ul>

<p style="margin-top: 30px;">Herhangi bir sorunuz olursa bizimle iletişime geçebilirsiniz:</p>
<p>📧 Email: destek@davetlink.tr<br>
💬 WhatsApp: [WhatsApp numaranız]<br>
❓ SSS: <a href="{{ route('public.faq') }}">Sık Sorulan Sorular</a></p>

<p>Mutlu günler dileriz,<br>
<strong>DavetLink Ekibi</strong></p>
@endsection
