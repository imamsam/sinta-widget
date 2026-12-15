{** OJS 3.4+ settings template. *}
<script>
	$(function() {ldelim}
		$('#sintaWidgetSettingsForm').pkpHandler('$.pkp.controllers.form.AjaxFormHandler');
	{rdelim});
</script>

<form class="pkp_form" id="sintaWidgetSettingsForm" method="post" action="{url router=PKP\core\PKPApplication::ROUTE_COMPONENT op="manage" category="blocks" plugin=$pluginName verb="settings" save=true}">
	{csrf}
	{include file="controllers/notification/inPlaceNotification.tpl" notificationId="sintaWidgetSettingsFormNotification"}
	<div id="description">{translate key="plugins.block.sintaWidget.settings.description"}</div>

	{fbvFormArea id="sintaWidgetSettingsFormArea"}
		{fbvElement type="text" id="sintaId" value=$sintaId label="plugins.block.sintaWidget.settings.sintaId" description="plugins.block.sintaWidget.settings.sintaIdDescription"}
		<div class="pkp_form_group">
			<label for="cacheHours">{translate key="plugins.block.sintaWidget.settings.cacheHours"}</label>
			<select id="cacheHours" name="cacheHours" class="selectMenu">
				{foreach from=$cacheHourOptions item=hours}
					<option value="{$hours|escape}"{if $cacheHours == $hours} selected="selected"{/if}>{$hours|escape} {translate key="plugins.block.sintaWidget.settings.hours"}</option>
				{/foreach}
			</select>
			<span class="description">{translate key="plugins.block.sintaWidget.settings.cacheHoursDescription"}</span>
		</div>
		<div class="pkp_form_group">
			<label for="templateStyle">{translate key="plugins.block.sintaWidget.settings.templateStyle"}</label>
			<select id="templateStyle" name="templateStyle" class="selectMenu">
				<option value="accreditation"{if $templateStyle == 'accreditation'} selected="selected"{/if}>{translate key="plugins.block.sintaWidget.settings.templateStyle.accreditation"}</option>
				<option value="compact"{if $templateStyle == 'compact'} selected="selected"{/if}>{translate key="plugins.block.sintaWidget.settings.templateStyle.compact"}</option>
				<option value="horizontal"{if $templateStyle == 'horizontal'} selected="selected"{/if}>{translate key="plugins.block.sintaWidget.settings.templateStyle.horizontal"}</option>
				<option value="vertical"{if $templateStyle == 'vertical'} selected="selected"{/if}>{translate key="plugins.block.sintaWidget.settings.templateStyle.vertical"}</option>
			</select>
			<span class="description">{translate key="plugins.block.sintaWidget.settings.templateStyleDescription"}</span>
		</div>
	{/fbvFormArea}
	<p class="description">{translate key="plugins.block.sintaWidget.settings.scrapeNote"}</p>
	{fbvFormButtons}
</form>
