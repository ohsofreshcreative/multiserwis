@if (!empty($block->preview))
@include('blocks.previews.preview-faq')
@else
<!--- faq --->

@php
// Unikalny prefiks, żeby kilka bloków FAQ na stronie nie miało tych samych ID
$faqUid = uniqid('faq-');
@endphp

<section
	data-gsap-anim="section"
	@if(!empty($section_id)) id="{{ $section_id }}" @endif
	@class([ 'b-faq relative -smt' ,
	$sectionClass=> filled($sectionClass),
	$section_class => filled($section_class),
	$background => filled($background) && $background !== 'none',
	])>

	<div class="__wrapper c-main">

		<h5 data-gsap-element="header" class="text-secondary">{{ $g_faq['header'] }}</h5>
		<div data-gsap-element="tabs" class="tabs-wrapper flex flex-col mt-4">
			@foreach ($r_faq as $item)
			<div class="tabs rounded-2xl bg-white border border-secondary h-max">
				<input class="tab-check" type="checkbox" name="{{ $faqUid }}" id="{{ $faqUid }}-{{ $loop->index }}">
				<label class="tabs-label flex items-center justify-between" for="{{ $faqUid }}-{{ $loop->index }}">
					<div class="flex items-center gap-4">
						<p class="!text-lg font-header">{{ $item['title'] }}</p>
					</div>
					<x-icon.arrow-up class="__arrow text-secondary w-3 h-4" />
				</label>
				<div class="tabs-content">
					{!! $item['txt'] !!}
				</div>
			</div>
			@endforeach
		</div>

	</div>

</section>
@endif