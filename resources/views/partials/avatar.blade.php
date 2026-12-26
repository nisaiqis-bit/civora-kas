@php($s = $size ?? 32)
@if($user->foto)
    <img src="{{ $user->foto_url }}" alt="" class="avatar" style="width:{{ $s }}px;height:{{ $s }}px" loading="lazy">
@else
    <span class="avatar avatar-initial" style="width:{{ $s }}px;height:{{ $s }}px;font-size:{{ round($s * .4) }}px" aria-hidden="true">{{ $user->inisial }}</span>
@endif
