<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Strings for component 'tiny_aipromptgen', language 'sr_cr'.
 *
 * @package    tiny_aipromptgen
 * @copyright  2025 AI4Teachers
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['aipromptgen:use'] = 'Користи генератор АИ промптова';
$string['aipromptgen_use'] = 'Користи генератор АИ промптова';
$string['audience_advanced'] = 'Напредни';
$string['audience_beginners'] = 'Почетници';
$string['audience_intermediate'] = 'Средњи ниво';
$string['audience_mixed'] = 'Мешовити ниво';
$string['audience_professional'] = 'Професионалци';
$string['audience_specialneeds'] = 'Посебне потребе';
$string['buttontitle'] = 'Генератор АИ промптова';
$string['cachedef_ratelimit'] = 'Број АИ захтева по кориснику у текућем сату (ограничење)';
$string['classtype_assessment'] = 'Провера/Тест';
$string['classtype_blended'] = 'Мешовита настава';
$string['classtype_discussion'] = 'Дискусија';
$string['classtype_fieldtrip'] = 'Теренска настава';
$string['classtype_groupwork'] = 'Групни рад';
$string['classtype_lab'] = 'Лабораторија/Практикум';
$string['classtype_lecture'] = 'Предавање';
$string['classtype_online'] = 'Онлајн/Виртуелно';
$string['classtype_project'] = 'Пројектна настава';
$string['classtype_review'] = 'Понављање/Утврђивање';
$string['classtype_seminar'] = 'Семинар';
$string['classtype_workshop'] = 'Радионица';
$string['default_language'] = 'Српски';
$string['error_access'] = 'Грешка приступа: {$a}';
$string['error_api'] = 'Грешка АИ сервиса: {$a}';
$string['error_connection'] = 'Повезивање са АИ сервисом није успело: {$a}';
$string['error_coreai_disabled'] = 'AI алати су искључени у овом курсу.';
$string['error_coreai_policy'] = 'Прво прихватите Moodle AI политику коришћења: отворите други Moodle AI алат (на пример AI асистента у курсу), прихватите политику и покушајте поново.';
$string['error_noapikey'] = 'OpenAI API кључ није подешен у подешавањима.';
$string['error_noclaudeapikey'] = 'У подешавањима није пронађен Claude API кључ.';
$string['error_nocoreai'] = 'Moodle AI није доступан. Подесите AI провајдера у Администрацији сајта > Додаци > AI (Moodle 4.5 или новији).';
$string['error_nocourseid'] = 'Обавезни параметар "courseid" недостаје или није исправан.';
$string['error_nocustom_endpoint'] = 'Адреса прилагођеног API-ја није подешена у подешавањима.';
$string['error_nodeepseek_apikey'] = 'DeepSeek API кључ није подешен у подешавањима.';
$string['error_noendpoint'] = 'Ollama адреса није подешена у подешавањима.';
$string['error_nogeminiapikey'] = 'Gemini API кључ није подешен у подешавањима.';
$string['error_ratelimit'] = 'Прекорачили сте највећи дозвољени број АИ захтева по сату. Покушајте поново касније.';
$string['error_unknownprovider'] = 'Непознат АИ провајдер: {$a}';
$string['error_unknownresponse'] = 'Неочекиван одговор АИ сервиса: {$a}';
$string['form_agebrowse'] = 'Изабери узраст или распон';
$string['form_ageexact'] = 'Тачан узраст';
$string['form_agerange_option'] = 'Распон узраста';
$string['form_agerangelabel'] = 'Узраст/разред ученика';
$string['form_audience'] = 'Публика (за наставника или за ученика)';
$string['form_audiencebrowse'] = 'Прегледај публику';
$string['form_backtocourse'] = 'Назад на курс';
$string['form_class_typelabel'] = 'Тип часа';
$string['form_classtypebrowse'] = 'Прегледај типове часа';
$string['form_copied'] = 'Копирано!';
$string['form_copy'] = 'Копирај у clipboard';
$string['form_course'] = 'Курс';
$string['form_download'] = 'Преузми .txt';
$string['form_includeimages'] = 'Укључи слике генерисане помоћу DALL-E';
$string['form_language'] = 'Језик промпта';
$string['form_languagebrowse'] = 'Прегледај језике';
$string['form_lessonbrowse'] = 'Прегледај…';
$string['form_lessoncount'] = 'Број часова';
$string['form_lessonduration'] = 'Трајање часа (минута)';
$string['form_lessonlabel'] = 'Наслов лекције';
$string['form_outcomesbrowse'] = 'Прегледај компетенције/исходе';
$string['form_outcomeslabel'] = 'Исходи / циљеви';
$string['form_provider'] = 'Провајдер';
$string['form_purpose'] = 'Сврха промпта (нпр. план часа, квиз, рубрика)';
$string['form_purposebrowse'] = 'Прегледај сврхе';
$string['form_reset'] = 'Обриши сачувани промпт';
$string['form_response'] = 'Одговор AI-ja';
$string['form_response_heading'] = 'Одговор';
$string['form_result'] = 'Генерисани АИ промпт';
$string['form_sendtoai'] = 'Пошаљи AI-ju';
$string['form_sendtochatgpt'] = 'Пошаљи у ChatGPT';
$string['form_subjectlabel'] = 'Предмет';
$string['form_subjectplaceholder'] = 'нпр. Математика, Биологија...';
$string['form_submit'] = 'Генериши промпт';
$string['form_templates_label'] = 'Брзи шаблони';
$string['form_topicbrowse'] = 'Прегледај теме';
$string['form_topiclabel'] = 'Тема/Одељак';
$string['help_agerange'] = 'Упишите узраст или разред, или кликните на Прегледај да изаберете тачан узраст или распон';
$string['help_audience'] = 'Упишите публику или кликните на Прегледај да изаберете';
$string['help_classtype'] = 'Упишите тип часа или кликните на Прегледај да изаберете са листе';
$string['help_language'] = 'Упишите језик или кликните на Прегледај да изаберете међу инсталираним језицима';
$string['help_lesson'] = 'Упишите наслов лекције или кликните на Прегледај да изаберете одељак/активност';
$string['help_lessonbrowse'] = 'Прегледај одељке и активности';
$string['help_outcomes'] = 'Наведите исходе/циљеве (један или више)';
$string['help_outcomesbrowse'] = 'Прегледај компетенције/исходе';
$string['help_purpose'] = 'Упишите сврху или кликните на Прегледај да изаберете са листе';
$string['help_subjectchange'] = 'По потреби промените назив предмета';
$string['help_topic'] = 'Упишите тему или кликните на Прегледај да изаберете међу одељцима курса';
$string['history_clear'] = 'Обриши све сачуване промптове';
$string['history_clear_confirm'] = 'Обрисати све ваше сачуване промптове и одговоре у овом курсу?';
$string['history_delete'] = 'Обриши';
$string['history_disabled'] = 'Администратор је искључио чување промптова.';
$string['history_empty'] = 'Још нема сачуваних промптова у овом курсу.';
$string['history_failed'] = 'Сачувани промптови нису учитани.';
$string['history_response'] = 'Прикажи одговор';
$string['history_toggle'] = 'Сачувани промптови';
$string['history_use'] = 'Користи промпт';
$string['label_ageexact_aria'] = 'Вредност тачног узраста';
$string['label_agerange'] = 'Узраст/разред ученика';
$string['label_agerange_from_aria'] = 'Распон узраста од';
$string['label_agerange_to_aria'] = 'Распон узраста до';
$string['label_audience'] = 'Публика';
$string['label_classtype'] = 'Тип часа';
$string['label_language'] = 'Језик';
$string['label_lesson'] = 'Наслов лекције';
$string['label_lessoncount'] = 'Број часова';
$string['label_lessonduration'] = 'Трајање часа';
$string['label_outcomes'] = 'Исходи';
$string['label_purpose'] = 'Сврха';
$string['label_subject'] = 'Предмет';
$string['label_topic'] = 'Наставна тема (област)';
$string['lang_bs'] = 'Босански';
$string['lang_de'] = 'Немачки';
$string['lang_en'] = 'Енглески';
$string['lang_es'] = 'Шпански';
$string['lang_fr'] = 'Француски';
$string['lang_hr'] = 'Хрватски';
$string['lang_it'] = 'Италијански';
$string['lang_ja'] = 'Јапански';
$string['lang_nl'] = 'Холандски';
$string['lang_pl'] = 'Пољски';
$string['lang_pt'] = 'Португалски';
$string['lang_ru'] = 'Руски';
$string['lang_sk'] = 'Словачки';
$string['lang_sr'] = 'Српски';
$string['lang_sr_cr'] = 'Српски (ћирилица)';
$string['lang_sr_lt'] = 'Српски (латиница)';
$string['lang_zh'] = 'Кинески';
$string['notallowed'] = 'Овај алат је доступан само наставницима и менаџерима у овом курсу.';
$string['openpromptbuilder'] = 'Отвори АИ генератор промптова';
$string['option_lessonplan'] = 'План часа';
$string['option_quiz'] = 'Питања за квиз';
$string['option_rubric'] = 'Рубрика за оцењивање';
$string['option_student'] = 'За ученика';
$string['option_teacher'] = 'За наставника';
$string['option_worksheet'] = 'Радни лист / активности';
$string['placeholder_agerange'] = 'нпр. 15 или 10–12';
$string['pluginname'] = 'Генератор АИ промптова';
$string['privacy:metadata:claude'] = 'Промптови се шаљу компанији Anthropic (Claude) када наставник изабере овог провајдера.';
$string['privacy:metadata:coreai'] = 'Промптови се прослеђују Moodle AI подсистему, који их шаље AI провајдеру који је подесио администратор.';
$string['privacy:metadata:custom'] = 'Промптови се шаљу прилагођеном сервису компатибилном са OpenAI API-јем, који је подесио администратор, када наставник изабере овог провајдера.';
$string['privacy:metadata:deepseek'] = 'Промптови се шаљу сервису DeepSeek када наставник изабере овог провајдера.';
$string['privacy:metadata:gemini'] = 'Промптови се шаљу компанији Google (Gemini) када наставник изабере овог провајдера.';
$string['privacy:metadata:history'] = 'Промптови које је наставник послао АИ провајдеру, са одговорима, да би могли поново да се користе.';
$string['privacy:metadata:history:courseid'] = 'Курс у коме је промпт направљен.';
$string['privacy:metadata:history:prompt'] = 'Текст промпта.';
$string['privacy:metadata:history:provider'] = 'АИ провајдер коме је промпт послат.';
$string['privacy:metadata:history:response'] = 'Одговор АИ провајдера.';
$string['privacy:metadata:history:timecreated'] = 'Када је промпт послат.';
$string['privacy:metadata:history:userid'] = 'Наставник који је послао промпт.';
$string['privacy:metadata:ollama'] = 'Промптови се шаљу Ollama серверу, који је подесио администратор, када наставник изабере овог провајдера.';
$string['privacy:metadata:openai'] = 'Промптови се шаљу компанији OpenAI када наставник изабере овог провајдера.';
$string['privacy:metadata:preference:fields'] = 'Узраст, тип часа, број и трајање часова, језик, сврха и публика које је наставник последње користио у сваком курсу, да се форма следећи пут попуни.';
$string['privacy:metadata:prompt'] = 'Промпт који наставник састави и пошаље. Може да садржи називе курса, теме, лекције и исхода и сваки текст који наставник дода. Подаци који идентификују корисника се не шаљу.';
$string['prompt_age'] = 'Узраст ученика: {$a} година';
$string['prompt_audience'] = 'Циљна публика: {$a}';
$string['prompt_class_type'] = 'Тип часа: {$a}';
$string['prompt_duration'] = 'Трајање по часу: {$a} минута';
$string['prompt_expert'] = 'Ти си стручни наставник. Направи детаљан план часа.';
$string['prompt_footer'] = 'Наведи структуриран план часа са циљевима, активностима и временским током.';
$string['prompt_instructions'] = 'Целокупан излаз напиши на наведеном језику. Обезбеди да садржај одговара датом узрасту/разреду ученика, да се, када је применљиво, уклапа у локални наставни план и програм и да директно подржава наведене циљеве. Излаз јасно структуирај, користећи наслове, поднаслове и набрајања где је прикладно.';
$string['prompt_language'] = 'Језик: {$a}';
$string['prompt_lesson_title'] = 'Наслов лекције: {$a}';
$string['prompt_num_lessons'] = 'Број часова: {$a}';
$string['prompt_outcomes'] = 'Исходи учења/компетенције:';
$string['prompt_prefix'] = 'Ти си стручни инструкциони дизајнер који помаже наставнику у Moodle курсу {$a->course}.';
$string['prompt_purpose'] = 'Сврха: {$a}';
$string['prompt_subject'] = 'Предмет: {$a}';
$string['prompt_topic'] = 'Тема: {$a}';
$string['provider_coreai'] = 'Moodle AI';
$string['provider_custom'] = 'Прилагођени API';
$string['provider_notconfigured'] = '{$a} (није подешено)';
$string['purpose_activity'] = 'Дизајн активности';
$string['purpose_explanation'] = 'Објашњење';
$string['purpose_lessonplan'] = 'План часа';
$string['purpose_project'] = 'Оквир пројекта';
$string['purpose_quiz'] = 'Квиз/Провера знања';
$string['purpose_rubric'] = 'Рубрика';
$string['purpose_summary'] = 'Сажетак';
$string['purpose_syllabus'] = 'Силабус';
$string['setting_apikey'] = 'OpenAI API кључ';
$string['setting_apikey_desc'] = 'API кључ за OpenAI. Чува се у Moodle конфигурацији.';
$string['setting_claude_apikey'] = 'Claude API кључ';
$string['setting_claude_apikey_desc'] = 'API кључ за Anthropic Claude. Чува се у Moodle конфигурацији.';
$string['setting_claude_model'] = 'Claude модел';
$string['setting_claude_model_desc'] = 'Модел за Claude (нпр. claude-opus-5-5, claude-sonnet-5-5, claude-haiku-5-5). Подразумевано: claude-opus-5-5. Подешавање температуре се не шаље Claude-u, јер га актуелни Claude модели не прихватају.';
$string['setting_custom_apikey'] = 'Прилагођени API кључ (опционо)';
$string['setting_custom_apikey_desc'] = 'API кључ за прилагођени ендпоинт. Оставите празно ако није потребан.';
$string['setting_custom_endpoint'] = 'Прилагођени API ендпоинт';
$string['setting_custom_endpoint_desc'] = 'Пун URL прилагођеног ендпоинта компатибилног са OpenAI (нпр. http://localhost:1234/v1/chat/completions).';
$string['setting_custom_model'] = 'Модел прилагођеног API-ja';
$string['setting_custom_model_desc'] = 'Назив модела који се шаље прилагођеном ендпоинту.';
$string['setting_deepseek_apikey'] = 'DeepSeek API кључ';
$string['setting_deepseek_apikey_desc'] = 'API кључ за DeepSeek. Набавите га на https://platform.deepseek.com/';
$string['setting_deepseek_model'] = 'DeepSeek модел';
$string['setting_deepseek_model_desc'] = 'Модел за DeepSeek (нпр. deepseek-chat, deepseek-reasoner).';
$string['setting_gemini_apikey'] = 'Gemini API кључ';
$string['setting_gemini_apikey_desc'] = 'API кључ за Google Gemini. Чува се у Moodle конфигурацији.';
$string['setting_gemini_model'] = 'Gemini модел';
$string['setting_gemini_model_desc'] = 'Модел за Gemini (нпр. gemini-3.8-flash). Подразумевано: gemini-3.8-flash.';
$string['setting_history_days'] = 'Чувај сачуване промптове (дана)';
$string['setting_history_days_desc'] = 'Сачувани промптови старији од овога бришу се сваке ноћи. 0 их чува док их наставник не обрише. Подразумевано: 90.';
$string['setting_history_enabled'] = 'Чување промптова (историја)';
$string['setting_history_enabled_desc'] = 'Чува промптове које наставник пошаље АИ провајдеру, заједно са одговорима, да их може поново користити. Види их само наставник који их је послао. Обухваћени су Moodle Привацy API-jem.';
$string['setting_max_tokens'] = 'Максималан број токена';
$string['setting_max_tokens_desc'] = 'Максималан број токена (речи/знакова) у одговору AI-ja. Подразумевано: 1024. Веће вредности омогућавају дуже одговоре, али коштају више. За Gemini ово одређује maxOutputTokens; за Ollama се користи када је подешавање Ollama максималних токена празно. Модели који размишљају пре одговора (Claude, Gemini, GPT-5 и o-serija) добијају најмање 16000, јер се размишљање рачуна у ограничење.';
$string['setting_model'] = 'OpenAI модел';
$string['setting_model_desc'] = 'Модел за OpenAI (нпр. gpt-5-mini, gpt-5, gpt-4.1-mini). Подразумевано: gpt-5-mini. GPT-5 и o-serija не прихватају подешавање температуре, па им се оно не шаље.';
$string['setting_ollama_endpoint'] = 'Ollama ендпоинт';
$string['setting_ollama_endpoint_desc'] = 'Основни URL локалног Ollama сервера (нпр. http://localhost:11434).';
$string['setting_ollama_model'] = 'Ollama модел';
$string['setting_ollama_model_desc'] = 'Назив локалног модела учитаног у Ollami (нпр. llama3, llama3.2, mistral, codellama, phi3:mini).';
$string['setting_ollama_num_predict'] = 'Максималан број токена за Ollamu (num_predict)';
$string['setting_ollama_num_predict_desc'] = 'Максималан број токена за генерисање (опција num_predict). Мања вредност даје брже одговоре.';
$string['setting_ollama_schema'] = 'Шема структурираног излаза за Ollamu';
$string['setting_ollama_schema_desc'] = 'Опциона JSON шема којом се ограничавају одговори Ollame (оставите празно за слободан текст).';
$string['setting_ollama_timeout'] = 'Временско ограничење захтева за Ollamu (секунде)';
$string['setting_ollama_timeout_desc'] = 'Максимално време у секундама за чекање одговора Ollame.';
$string['setting_rate_limit'] = 'Ограничење захтева (по сату)';
$string['setting_rate_limit_desc'] = 'Број АИ захтева дозвољених по кориснику на сат. Поставите 0 да искључите ограничење. Подразумевано: 50.';
$string['setting_system_prompt'] = 'Системски промпт';
$string['setting_system_prompt_desc'] = 'Прилагођена инструкција која се шаље AI-ju пре сваког захтева (важи за све провајдере). Оставите празно да бисте користили уграђену подразумевану: "Yоу аре а хелпфул ассистант." Повећајте за дуге излазе.';
$string['setting_temperature'] = 'Температура';
$string['setting_temperature_desc'] = 'Одређује случајност одговора AI-ja (0.0 = детерминистичко, 2.0 = веома креативно). Подразумевано: 0.7. Не шаље се Claude-u и GPT-5/o-serija моделима, који прихватају само своју подразумевану вредност.';
$string['setting_templates'] = 'Унапред дефинисани шаблони (JSON)';
$string['setting_templates_desc'] = 'JSON низ шаблона. Сваки шаблон треба да буде објекат са "title" и "prompt". Ако је празно, користе се уграђени подразумевани шаблони.<br><br><b>Доступни маркери:</b> {subject}, {topic}, {lesson}, {audience}, {outcomes}, {style}, {purpose}, {language}.<br><br><b>Пример 1 (једноставан):</b><br><pre>[
  {
    "title": "Glossary",
    "prompt": "Create a list of 10 key terms for {subject}, topic: {topic}. Audience: {audience}."
  }
]</pre><br><b>Пример 2 (сложен, са новим редовима):</b><br><pre>[
  {
    "title": "Detailed Lesson Plan",
    "prompt": "Write a 5E lesson plan for {subject}.\\n\\nTopic: {topic}\\nOutcomes: {outcomes}"
  }
]</pre>';
$string['setting_templates_export'] = 'Преузми шаблоне који се тренутно користе као JSON (измени их и налепи резултат изнад)';
$string['setting_templates_invalid'] = 'Шаблони морају бити JSON низ објеката од којих сваки има "title" и "prompt", на пример [{"title": "Glossary", "prompt": "..."}]. Проблем: {$a}';
$string['status_connecting'] = 'Повезивање...';
$string['status_copiedclipboard'] = 'Копирано у clipboard!';
$string['status_copiedrichtext'] = 'Копирано као Rich Text!';
$string['status_copyfailed'] = 'Копирање није успело';
$string['status_done'] = 'Завршено';
$string['status_error'] = 'Грешка';
$string['status_error_occurred'] = 'Дошло је до грешке';
$string['status_error_rendering_markdown'] = 'Грешка при приказивању Markdowna.';
$string['status_finished'] = 'Завршено';
$string['status_generating'] = 'Генерисање...';
$string['status_receiving'] = 'Пријем података...';
$string['status_started'] = 'Започето';
$string['status_streaming'] = 'Стримовање...';
$string['status_timeout'] = 'Време је истекло (недовршено)';
$string['system_role'] = 'Ви сте користан асистент.';
$string['task_cleanup_history'] = 'Брисање истеклих сачуваних промптова';
$string['template_bloom_prompt'] = 'Направи 5 питања по Блумовој таксономији за:
Тема: {topic}
Циљна група: {audience}
Исходи: {outcomes}';
$string['template_bloom_title'] = 'Питања по Блумовој таксономији';
$string['template_differentiation_prompt'] = 'Осмисли три верзије исте активности (подршка, основни ниво, проширење) за:
Предмет: {subject}
Тема: {topic}
Циљна група: {audience}
Исходи: {outcomes}
Циљ учења нека остане исти, а мењај само подршку и ниво изазова.';
$string['template_differentiation_title'] = 'Диференциране активности';
$string['template_formative_prompt'] = 'Напиши формативну проверу од 5 питања у различитим форматима, са кључем одговора и кратком напоменом о погрешном схватању које свако питање открива.
Тема: {topic}
Циљна група: {audience}
Исходи: {outcomes}';
$string['template_formative_title'] = 'Формативна провера';
$string['template_homework_prompt'] = 'Предложи три домаћа задатка од по 15-20 минута којима се вежба {topic} за циљну групу: {audience}.
За сваки задатак наведи критеријуме успеха и процењено време.
Исходи: {outcomes}';
$string['template_homework_title'] = 'Домаћи задаци';
$string['template_lessonplan_prompt'] = 'Направи структурисану припрему за час од 45 минута.
Предмет: {subject}
Тема: {topic}
Тип наставе: {style}
Исходи: {outcomes}';
$string['template_lessonplan_title'] = 'Нацрт припреме за час';
$string['template_project_prompt'] = 'Напиши опис пројекта намењен ученицима за предмет {subject}, тема: {topic}.
Циљна група: {audience}
Наведи циљ, кораке, резултате које треба предати, временски план и како ће се оцењивати у односу на исходе: {outcomes}';
$string['template_project_title'] = 'Опис пројекта';
$string['template_rubric_prompt'] = 'Направи рубрику за оцењивање са 4 нивоа постигнућа и 4-5 критеријума за:
Предмет: {subject}
Тема: {topic}
Циљна група: {audience}
Исходи: {outcomes}
Прикажи је као табелу и опиши сваки ниво мерљивим, видљивим показатељима.';
$string['template_rubric_title'] = 'Рубрика за оцењивање';
$string['template_socratic_prompt'] = 'Ти си сократовски тутор. Помози кориснику да разуме {topic} постављајући питања која га воде.
Контекст: {subject}';
$string['template_socratic_title'] = 'Сократовски тутор';
$string['template_summary_prompt'] = 'Дај кратак сажетак кључних појмова за {topic},
прилагођен ученицима узраста: {audience}.';
$string['template_summary_title'] = 'Кратак сажетак';
$string['tooltip_editprompt'] = 'Измените генерисани промпт пре слања';
$string['tooltip_provider_not_configured'] = 'Ниједан АИ провајдер није подешен.';
$string['view_html'] = 'HTML';
$string['view_htmlcode'] = 'HTML КОД';
$string['view_raw'] = 'RAW';
$string['view_text'] = 'ТЕКСТ';
