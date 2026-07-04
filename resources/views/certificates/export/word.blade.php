<html xmlns:o="urn:schemas-microsoft-com:office:office"
      xmlns:w="urn:schemas-microsoft-com:office:word"
      xmlns="http://www.w3.org/TR/REC-html40">
<head>
<meta charset="utf-8">
<title>{{ $title }}</title>
<!--[if gte mso 9]><xml><w:WordDocument><w:View>Print</w:View></w:WordDocument></xml><![endif]-->
<style>
    @page { size: 8.5in 11in; margin: 0.75in; }
    body { font-family: 'Times New Roman', Times, serif; font-size: 12pt; color: #000; }
    table.header-table { width: 100%; border-collapse: collapse; }
    td.logo-cell { width: 95px; text-align: center; vertical-align: middle; }
    img.logo { width: 88px; height: 88px; }
    td.header-text { text-align: center; font-size: 12pt; line-height: 1.35; }
    .city, .barangay, .office { font-weight: bold; }
    .title { text-align: center; font-size: 20pt; font-weight: bold; margin: 18pt 0 20pt; }
    p { margin: 0 0 10pt; text-align: justify; text-indent: 48pt; line-height: 1.6; }
    .salute { text-indent: 0; }
    .field { font-weight: bold; text-decoration: underline; }
    .signature { margin-top: 60pt; text-align: right; padding-right: 36pt; position: relative; z-index: 1; }
    .sign-name { font-weight: bold; text-decoration: underline; }
    .page-wrap { position: relative; }
    .watermark { position: absolute; left: 0; right: 0; top: 180pt; text-align: center; z-index: 0; }
    .watermark img { width: 320pt; opacity: 0.08; }
    .content { position: relative; z-index: 1; }
</style>
</head>
<body>
<div class="page-wrap">
@if($barangayLogo)
<div class="watermark"><img src="{{ $barangayLogo }}" alt=""></div>
@endif
<div class="content">
<table class="header-table">
<tr>
    <td class="logo-cell">@if($cityLogo)<img src="{{ $cityLogo }}" class="logo">@endif</td>
    <td class="header-text">
        <div>Republic of the Philippines</div>
        <div>Province of Negros Occidental</div>
        <div class="city">CITY OF BAGO</div>
        <div class="barangay">BARANGAY {{ $barangayName }}</div>
        <div class="office">OFFICE OF THE PUNONG BARANGAY</div>
    </td>
    <td class="logo-cell">@if($barangayLogo)<img src="{{ $barangayLogo }}" class="logo">@endif</td>
</tr>
</table>

<div class="title">{{ $title }}</div>

@if($template === 'indigency-certification')
    <p class="salute">To Whom It May Concern:</p>
    <p>This is to certify that <span class="field">{{ $fullName }}</span>, born on <span class="field">{{ $birthdate }}</span>, <span class="field">{{ $age }}</span> years old, <span class="field">{{ $genderLower }}</span> (sex), <span class="field">{{ $civilStatus }}</span> (civil status) and a resident of Purok/Subd. <span class="field">{{ $purok }}</span>, Barangay {{ $barangayDisplay }}, Bago City is an indigent family in this Barangay.</p>
    <p>This certification is issued upon the request of {{ $possessive }} for <span class="field">{{ $purpose }}</span> for whatever lawful purpose it may serve {{ $object }} best.</p>
    <p>Given and signed this <span class="field">{{ $day }}</span> day of <span class="field">{{ $month }}</span> <span class="field">{{ $year }}</span> in this Barangay, City of Bago, Philippines.</p>
@else
    <p class="salute">To Whom It May Concern:</p>
    <p>This is to certify that <span class="field">{{ $fullName }}</span>, <span class="field">{{ $age }}</span> years old, <span class="field">{{ $genderLower }}</span> is a bonafide resident of Purok <span class="field">{{ $purok }}</span>, Barangay {{ $barangayDisplay }}, Bago City, and known to be a person with good moral character in the community.</p>
    <p>That {{ $pronoun }} has never been accused of any crime involving moral turpitude.</p>
    <p>In witness hereof, we have here to set our hands this <span class="field">{{ $day }}</span> day of <span class="field">{{ $month }}</span>, <span class="field">{{ $year }}</span>, in this Barangay, City of Bago, Philippines.</p>
@endif

<div class="signature">
    <div class="sign-name">{{ $captain }}</div>
    <div>Punong Barangay</div>
</div>
</div>
</div>
</body>
</html>
