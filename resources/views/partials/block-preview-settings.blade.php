@php
$previewBackgrounds = [
'section-white' => 'Białe tło',
'section-light' => 'Jasne tło',
'section-gray' => 'Szare tło',
'section-brand' => 'Tło marki',
'section-gradient' => 'Gradient',
'section-dark' => 'Ciemne tło',
];

$previewSettings = [];

$previewId = $section_id ?? ($id ?? null);
$previewClass = $section_class ?? ($class ?? null);

if (!empty($previewId)) $previewSettings[] = ['label' => '#' . $previewId];
if (!empty($previewClass)) $previewSettings[] = ['label' => '.' . $previewClass];

if (!empty($background) && $background !== 'none') {
$previewSettings[] = ['label' => $previewBackgrounds[$background] ?? $background, 'mod' => 'background'];
}
if (!empty($lightbg)) $previewSettings[] = ['label' => 'Jasne tło', 'mod' => 'background'];
if (!empty($graybg)) $previewSettings[] = ['label' => 'Szare tło', 'mod' => 'background'];
if (!empty($whitebg)) $previewSettings[] = ['label' => 'Białe tło', 'mod' => 'background'];
if (!empty($brandbg)) $previewSettings[] = ['label' => 'Tło marki', 'mod' => 'background'];

if (!empty($flip)) $previewSettings[] = ['label' => 'Odwrotna kolejność'];
if (!empty($wide)) $previewSettings[] = ['label' => 'Szeroka kolumna'];
if (!empty($gap)) $previewSettings[] = ['label' => 'Większy odstęp'];
if (!empty($nolist)) $previewSettings[] = ['label' => 'Brak punktatorów'];
if (!empty($nomt)) $previewSettings[] = ['label' => 'Brak marginesu górnego', 'mod' => 'nomt'];
@endphp

@if (!empty($previewSettings))
<div class="acf-preview__settings">
	@foreach ($previewSettings as $setting)
	<span @class(['acf-preview__setting', 'acf-preview__setting--' . ($setting['mod'] ?? '') => !empty($setting['mod'])])>{{ $setting['label'] }}</span>
	@endforeach
</div>
@endif
