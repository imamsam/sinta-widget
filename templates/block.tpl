{**
 * plugins/blocks/sintaWidget/templates/block.tpl
 *
 * Public SINTA Widget block. Data is supplied only by getContents().
 *}
<link rel="stylesheet" href="{$sintaWidgetCssUrl|escape}" />

{if !$sintaWidgetData.error && $sintaWidgetData.name}
	<div class="sinta-widget sinta-widget--{$sintaWidgetTemplateStyle|escape}{if $sintaWidgetRankClass} sinta-widget--rank-{$sintaWidgetRankClass|escape}{/if}" data-sinta-widget="1">
		{if $sintaWidgetTemplateStyle == 'accreditation'}
			<div class="sinta-widget__accreditation-header">
				<div>
					<span class="sinta-widget__accreditation-kicker">SINTA - Science and Technology Index</span>
					<h2>{translate key="plugins.block.sintaWidget.currentAccreditation"}</h2>
				</div>
				<img class="sinta-widget__logo" src="{$sintaWidgetLogoUrl|escape}" alt="SINTA" />
			</div>

			<div class="sinta-widget__identity">
				<div class="sinta-widget__accreditation-rank" aria-label="{$sintaWidgetData.rank|escape}">
					{if $sintaWidgetRankNumber}<span>S</span><span>{$sintaWidgetRankNumber|escape}</span>{else}<span>SINTA</span>{/if}
				</div>
				<div class="sinta-widget__identity-content">
					<h3>{$sintaWidgetData.name|escape}</h3>
					{if $sintaWidgetAffiliation}<p>{$sintaWidgetAffiliation|escape}</p>{/if}
				</div>
			</div>

			{if $sintaWidgetData.pIssn || $sintaWidgetData.eIssn}
				<div class="sinta-widget__accreditation-issn">
					{if $sintaWidgetData.pIssn}<span>P-ISSN: {$sintaWidgetData.pIssn|escape}</span>{/if}
					{if $sintaWidgetData.eIssn}<span>E-ISSN: {$sintaWidgetData.eIssn|escape}</span>{/if}
				</div>
			{/if}

			<div class="sinta-widget__accreditation-stats">
				{if $sintaWidgetData.citations !== '' || $sintaWidgetData.impact !== ''}
					<div class="sinta-widget__accreditation-stat-row{if $sintaWidgetData.citations === '' || $sintaWidgetData.impact === ''} sinta-widget__accreditation-stat-row--single{/if}">
						{if $sintaWidgetData.citations !== ''}
							<div class="sinta-widget__accreditation-stat">
								<strong>{$sintaWidgetData.citations|escape}</strong>
								<span>{translate key="plugins.block.sintaWidget.citations"}</span>
							</div>
						{/if}
						{if $sintaWidgetData.impact !== ''}
							<div class="sinta-widget__accreditation-stat">
								<strong>{$sintaWidgetData.impact|escape}</strong>
								<span>Impact</span>
							</div>
						{/if}
					</div>
				{/if}
				{if isset($sintaWidgetData.hIndex) && $sintaWidgetData.hIndex !== ''}
					<div class="sinta-widget__accreditation-stat sinta-widget__accreditation-stat--hindex{if $sintaWidgetData.citations !== '' || $sintaWidgetData.impact !== ''} sinta-widget__accreditation-stat--separated{/if}">
						<strong>{$sintaWidgetData.hIndex|escape}</strong>
						<span>H-Index</span>
					</div>
				{/if}
			</div>

			<a class="sinta-widget__accreditation-footer" href="{$sintaWidgetData.url|escape}" target="_blank" rel="noopener noreferrer">{translate key="plugins.block.sintaWidget.viewSinta"} <span aria-hidden="true">&nearr;</span></a>
			<div class="sinta-widget__accreditation-credit">{translate key="plugins.block.sintaWidget.poweredByAlankar"} <a href="https://alankar.id" target="_blank" rel="noopener noreferrer">alankar.id</a></div>
		{elseif $sintaWidgetTemplateStyle == 'horizontal'}
			<div class="sinta-widget__horizontal-header">
				<div class="sinta-widget__horizontal-brand">
					<img src="{$sintaWidgetLogoUrl|escape}" alt="SINTA" width="48" height="48" />
					<div><span>SINTA - Science and Technology Index</span><strong>{translate key="plugins.block.sintaWidget.currentAccreditation"}</strong></div>
				</div>
				{if $sintaWidgetRankNumber}<div class="sinta-widget__horizontal-rank">S{$sintaWidgetRankNumber|escape}</div>{/if}
			</div>
			<div class="sinta-widget__horizontal-body">
				<h3>{$sintaWidgetData.name|escape}</h3>
				{if $sintaWidgetAffiliation}<p class="sinta-widget__horizontal-affiliation">{$sintaWidgetAffiliation|escape}</p>{/if}
				{if $sintaWidgetData.pIssn || $sintaWidgetData.eIssn}
					<div class="sinta-widget__horizontal-issn">
						{if $sintaWidgetData.pIssn}<span>P-ISSN: {$sintaWidgetData.pIssn|escape}</span>{/if}
						{if $sintaWidgetData.eIssn}<span>E-ISSN: {$sintaWidgetData.eIssn|escape}</span>{/if}
					</div>
				{/if}
				{if $sintaWidgetData.citations !== ''}<div class="sinta-widget__horizontal-metric"><span>{translate key="plugins.block.sintaWidget.citations"}</span><strong>{$sintaWidgetData.citations|escape}</strong></div>{/if}
				{if $sintaWidgetData.impact !== ''}<div class="sinta-widget__horizontal-metric"><span>Impact</span><strong>{$sintaWidgetData.impact|escape}</strong></div>{/if}
				{if isset($sintaWidgetData.hIndex) && $sintaWidgetData.hIndex !== ''}<div class="sinta-widget__horizontal-metric"><span>H-Index</span><strong>{$sintaWidgetData.hIndex|escape}</strong></div>{/if}
				<a class="sinta-widget__horizontal-link" href="{$sintaWidgetData.url|escape}" target="_blank" rel="noopener noreferrer">{translate key="plugins.block.sintaWidget.viewSinta"} <span aria-hidden="true">&nearr;</span></a>
			</div>
			<div class="sinta-widget__accreditation-credit">{translate key="plugins.block.sintaWidget.poweredByAlankar"} <a href="https://alankar.id" target="_blank" rel="noopener noreferrer">alankar.id</a></div>
		{elseif $sintaWidgetTemplateStyle == 'vertical'}
			<div class="sinta-widget__vertical-layout">
				<div class="sinta-widget__vertical-rail">
					<img src="{$sintaWidgetLogoUrl|escape}" alt="SINTA" width="64" height="64" />
					{if $sintaWidgetRankNumber}<strong class="sinta-widget__vertical-rank">S{$sintaWidgetRankNumber|escape}</strong>{/if}
					<span class="sinta-widget__vertical-word" aria-hidden="true">SINTA</span>
				</div>
				<div class="sinta-widget__vertical-body">
					<h3>{$sintaWidgetData.name|escape}</h3>
					{if $sintaWidgetAffiliation}<p class="sinta-widget__vertical-affiliation">{$sintaWidgetAffiliation|escape}</p>{/if}
					{if $sintaWidgetData.pIssn || $sintaWidgetData.eIssn}
						<div class="sinta-widget__vertical-issn">
							{if $sintaWidgetData.pIssn}<div class="sinta-widget__vertical-metric"><span>P-ISSN</span><strong>{$sintaWidgetData.pIssn|escape}</strong></div>{/if}
							{if $sintaWidgetData.eIssn}<div class="sinta-widget__vertical-metric"><span>E-ISSN</span><strong>{$sintaWidgetData.eIssn|escape}</strong></div>{/if}
						</div>
					{/if}
					{if $sintaWidgetData.citations !== ''}<div class="sinta-widget__vertical-metric"><span>{translate key="plugins.block.sintaWidget.citations"}</span><strong>{$sintaWidgetData.citations|escape}</strong></div>{/if}
					{if $sintaWidgetData.impact !== ''}<div class="sinta-widget__vertical-metric"><span>Impact</span><strong>{$sintaWidgetData.impact|escape}</strong></div>{/if}
					{if isset($sintaWidgetData.hIndex) && $sintaWidgetData.hIndex !== ''}<div class="sinta-widget__vertical-metric"><span>H-Index</span><strong>{$sintaWidgetData.hIndex|escape}</strong></div>{/if}
					<a class="sinta-widget__vertical-link" href="{$sintaWidgetData.url|escape}" target="_blank" rel="noopener noreferrer">{translate key="plugins.block.sintaWidget.viewSinta"} <span aria-hidden="true">&nearr;</span></a>
				</div>
			</div>
			<div class="sinta-widget__accreditation-credit">{translate key="plugins.block.sintaWidget.poweredByAlankar"} <a href="https://alankar.id" target="_blank" rel="noopener noreferrer">alankar.id</a></div>
		{else}
			<div class="sinta-widget__head">
				<span class="sinta-widget__eyebrow">SINTA JOURNAL</span>
			</div>
			<div class="sinta-widget__name">{$sintaWidgetData.name|escape}</div>
			{if $sintaWidgetData.pIssn || $sintaWidgetData.eIssn}
				<div class="sinta-widget__issn">
					{if $sintaWidgetData.pIssn}P-ISSN {$sintaWidgetData.pIssn|escape}{/if}
					{if $sintaWidgetData.pIssn && $sintaWidgetData.eIssn} &middot; {/if}
					{if $sintaWidgetData.eIssn}E-ISSN {$sintaWidgetData.eIssn|escape}{/if}
				</div>
			{/if}
			<div class="sinta-widget__stats">
				{if $sintaWidgetRankLabel}<div class="sinta-widget__stat sinta-widget__stat--rank"><strong>{$sintaWidgetRankLabel|escape}</strong><span>{translate key="plugins.block.sintaWidget.currentAccreditation"}</span></div>{/if}
				{if $sintaWidgetData.citations !== ''}
					<div class="sinta-widget__stat sinta-widget__stat--citation"><strong>{$sintaWidgetData.citations|escape}</strong><span>{translate key="plugins.block.sintaWidget.citations"}</span></div>
				{/if}
				{if $sintaWidgetData.impact !== ''}<div class="sinta-widget__stat sinta-widget__stat--impact"><strong>{$sintaWidgetData.impact|escape}</strong><span>Impact</span></div>{/if}
				{if isset($sintaWidgetData.hIndex) && $sintaWidgetData.hIndex !== ''}<div class="sinta-widget__stat sinta-widget__stat--hindex"><strong>{$sintaWidgetData.hIndex|escape}</strong><span>H-Index</span></div>{/if}
			</div>
			<a class="sinta-widget__link" href="{$sintaWidgetData.url|escape}" target="_blank" rel="noopener noreferrer">{translate key="plugins.block.sintaWidget.viewSinta"} <span aria-hidden="true">&nearr;</span></a>
			<div class="sinta-widget__compact-credit">{translate key="plugins.block.sintaWidget.poweredByAlankar"} <a href="https://alankar.id" target="_blank" rel="noopener noreferrer">alankar.id</a></div>
		{/if}

	</div>
{else}
	<div class="sinta-widget sinta-widget--error" data-sinta-widget="1">
		<div class="sinta-widget__error">
			<strong>{translate key="plugins.block.sintaWidget.unavailableTitle"}</strong>
			<span>{translate key="plugins.block.sintaWidget.unavailableText"}</span>
		</div>
	</div>
{/if}
