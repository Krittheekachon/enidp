@extends('emails.layouts.app')

@section('content')
@if($status === 'approved' || $status === 'revision_required')
@php
    $isApproved = $status === 'approved';
    $statusIconFile = $isApproved ? 'images/email/icon-check.png' : 'images/email/icon-alert.png';
    $statusIcon = isset($message) ? $message->embed(public_path($statusIconFile)) : asset($statusIconFile);
    $feedbackIconFile = 'images/email/icon-message.png';
    $feedbackIcon = isset($message) ? $message->embed(public_path($feedbackIconFile)) : asset($feedbackIconFile);
@endphp

<div class="mail-eyebrow">Assessment Status</div>

<h1>{{ $isApproved ? 'ผลการประเมินได้รับการอนุมัติแล้ว' : 'ส่งกลับให้แก้ไข' }}</h1>

<p class="mail-greeting">เรียน {{ $employee->name }}</p>

<p class="mail-lead">
    {{ $isApproved
        ? 'การประเมินสมรรถนะของท่านได้รับการอนุมัติครบทุกลำดับแล้ว ท่านสามารถดำเนินการจัดทำแผนพัฒนารายบุคคล (IDP) ในขั้นตอนถัดไป'
        : 'ผลการประเมินของท่านถูกส่งกลับให้แก้ไข กรุณาเข้าสู่ระบบเพื่อตรวจสอบข้อเสนอแนะจากผู้ประเมินและดำเนินการแก้ไขรายการที่เกี่ยวข้อง' }}
</p>

<table role="presentation" class="mail-status{{ $isApproved ? '' : ' mail-status-returned' }}" width="100%" cellpadding="0" cellspacing="0">
    <tr>
        <td class="mail-status-cell" bgcolor="{{ $isApproved ? '#eef7f1' : '#fbf5e9' }}" style="border:1px solid {{ $isApproved ? '#c6ddcf' : '#e6d6b8' }}; border-radius:8px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                <tr>
                    <td class="mail-status-icon"><img src="{{ $statusIcon }}" width="26" height="26" alt="{{ $isApproved ? 'อนุมัติแล้ว' : 'ส่งกลับให้แก้ไข' }}"></td>
                    <td class="mail-status-text">สถานะ: {{ $isApproved ? 'อนุมัติแล้ว' : 'ส่งกลับให้แก้ไข' }}</td>
                </tr>
            </table>
        </td>
    </tr>
</table>

@if(! $isApproved && trim((string) $rejectComment) !== '')
<table role="presentation" class="mail-comment" width="100%" cellpadding="0" cellspacing="0" bgcolor="#fdf9f2">
    <tr>
        <td class="mail-comment-head">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                <tr>
                    <td class="mail-comment-icon"><img src="{{ $feedbackIcon }}" width="20" height="20" alt="ข้อเสนอแนะ"></td>
                    <td class="mail-comment-title">ข้อเสนอแนะจากผู้ประเมิน</td>
                </tr>
            </table>
        </td>
    </tr>
    <tr>
        <td class="mail-comment-body">{!! nl2br(e($rejectComment)) !!}</td>
    </tr>
</table>
@endif

<table role="presentation" class="mail-cta" width="100%" cellpadding="0" cellspacing="0">
    <tr>
        <td class="mail-cta-cell" bgcolor="#a22c36">
            <a class="mail-cta-link email-button" href="{{ $actionUrl }}">{{ $isApproved ? 'จัดทำแผน IDP' : 'ตรวจสอบและแก้ไขแบบประเมิน' }} &nbsp;&rarr;</a>
        </td>
    </tr>
</table>
@else
@php
    $statusDetails = match ($status) {
        'self_submitted' => [
            'title' => 'ส่งแบบประเมินแล้ว',
            'body' => 'ผลการประเมินของคุณอยู่ระหว่างรอการอนุมัติ กรุณาติดตามสถานะในระบบ',
            'button' => 'ดูสถานะการประเมิน',
            'tone' => 'primary',
        ],
        'unit_evaluated' => [
            'title' => 'หัวหน้าหน่วยอนุมัติผลการประเมินแล้ว',
            'body' => 'หัวหน้าหน่วยอนุมัติผลการประเมินของคุณแล้ว ตอนนี้ระบบยังอยู่ระหว่างรอการตรวจสอบจากหัวหน้างานลำดับถัดไป',
            'button' => 'ดูสถานะการประเมิน',
            'tone' => 'primary',
        ],
        'dept_evaluated' => [
            'title' => 'ผลการประเมินผ่านการตรวจสอบแล้ว',
            'body' => 'ผลการประเมินของคุณผ่านการตรวจสอบตามลำดับแล้ว ตอนนี้อยู่ระหว่างรอการยืนยันขั้นถัดไป',
            'button' => 'ดูสถานะการประเมิน',
            'tone' => 'primary',
        ],
        default => [
            'title' => 'อัปเดตสถานะผลการประเมิน',
            'body' => 'มีการอัปเดตสถานะผลการประเมินของคุณ กรุณาเข้าสู่ระบบเพื่อตรวจสอบรายละเอียด',
            'button' => 'ดูสถานะการประเมิน',
            'tone' => 'neutral',
        ],
    };
@endphp

<div class="mail-eyebrow">Assessment Status</div>

<h1>{{ $statusDetails['title'] }}</h1>

<p class="mail-lead">เรียน {{ $employee->name }} {{ $statusDetails['body'] }}</p>

@include('emails.partials.summary-card', [
    'tone' => $statusDetails['tone'],
    'title' => $statusDetails['title'],
    'count' => 1,
    'description' => $statusDetails['body'],
])

@include('emails.components.button', ['url' => $actionUrl, 'label' => $statusDetails['button']])
@endif
@endsection
