
<div class="form-group py-1 col-md-6">
    <label for="question-ar" class="form-label"> {{ __('Question in Arabic') }}</label>
    {!! html()->text('question[ar]')->value($faq ? $faq->getTranslation('question', 'ar') : null)->id('question-ar')->class('form-control col')->attribute(disable_on_show())->placeholder(__('Question in Arabic')) !!}
    {{ input_error($errors, 'question.ar') }}
</div>

<div class="form-group py-1 col-md-6">
    <label for="question-en" class="form-label"> {{ __('Question in English') }}</label>
    {!! html()->text('question[en]')->value($faq ? $faq->getTranslation('question', 'en') : null)->id('question-en')->class('form-control col')->attribute(disable_on_show())->placeholder(__('Question in English')) !!}
    {{ input_error($errors, 'question.en') }}
</div>

<div class="form-group py-1 col-md-6">
    <label for="answer-ar" class="form-label"> {{ __('Answer in Arabic') }}</label>
    {!! html()->textarea('answer[ar]')->value($faq ? $faq->getTranslation('answer', 'ar') : null)->id('answer-ar')->class('form-control col')->attribute(disable_on_show())->placeholder(__('Answer in Arabic')) !!}
    {{ input_error($errors, 'answer.ar') }}
</div>

<div class="form-group py-1 col-md-6">
    <label for="answer-en" class="form-label"> {{ __('Answer in English') }}</label>
    {!! html()->textarea('answer[en]')->value($faq ? $faq->getTranslation('answer', 'en') : null)->id('answer-en')->class('form-control col')->attribute(disable_on_show())->placeholder(__('Answer in English')) !!}
    {{ input_error($errors, 'answer.en') }}
</div>



