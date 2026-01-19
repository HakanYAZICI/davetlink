@extends('emails.layout')

@section('content')
<h1>Yeni RSVP Aldınız! 🎉</h1>

<p>Merhaba,</p>

<p><strong>{{ $eventTitle }}</strong> etkinliğiniz için yeni bir RSVP kaydı aldınız.</p>

<div class="info-box">
    <h3>👤 Davetli Bilgileri</h3>
    <p><strong>İsim:</strong> {{ $guestName }}</p>
    <p><strong>Durum:</strong> 
        @if($guestStatus === 'confirmed')
            ✅ Katılacak
        @elseif($guestStatus === 'declined')
            ❌ Katılamayacak
        @else
            ⏳ Kararsız
        @endif
    </p>
    @if($guestCount > 1)
        <p><strong>Kişi Sayısı:</strong> {{ $guestCount }}</p>
    @endif
</div>

<center>
    <a href="{{ route('guests.index') }}" class="button">Misafir Listesini Görüntüle</a>
</center>

<p style="margin-top: 20px;">Davetiyenizi görüntülemek için:</p>
<p><a href="{{ route('invitation.show', $eventSlug) }}" style="color: #f43f5e;">{{ route('invitation.show', $eventSlug) }}</a></p>

<p>İyi günler dileriz,<br>
<strong>DavetLink Ekibi</strong></p>
@endsection
