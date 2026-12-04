<?php
/**
 * Admin page template (фирменный интерфейс WCS).
 *
 * Все id, классы и имена полей, которые ищет assets/admin.js, сохранены.
 *
 * @package Taxonomy_Term_Migrator
 * @var array<string, string> $taxonomies
 * @var array                 $settings
 * @var array|null            $state
 * @var bool                  $running
 */

defined( 'ABSPATH' ) || exit;

$ttm_icon = static function ( $name ) {
	$paths = array(
		'overview' => '<rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/>',
		'migrate'  => '<path d="M7 4v13"/><path d="m3 13 4 4 4-4"/><path d="M17 20V7"/><path d="m21 11-4-4-4 4"/>',
		'cleanup'  => '<path d="M4 7h16"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M6 7l1 13h10l1-13"/><path d="M9 7V4h6v3"/>',
		'logo'     => '<path d="M4 6h10"/><path d="m11 3 3 3-3 3"/><path d="M20 18H10"/><path d="m13 15-3 3 3 3"/>',
	);
	return '<svg class="wcsui-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ( $paths[ $name ] ?? '' ) . '</svg>';
};

$ttm_switch = static function ( $name, $on, $running, $id = '' ) {
	return '<label class="wcsui-switch"><input type="checkbox" name="' . esc_attr( $name ) . '"' . ( $id ? ' id="' . esc_attr( $id ) . '"' : '' ) . ' value="1" ' . checked( $on, true, false ) . ' ' . disabled( $running, true, false ) . ' /><span class="wcsui-switch__track"><span class="wcsui-switch__knob"></span></span></label>';
};

$ttm_label = static function ( $slug ) use ( $taxonomies ) {
	if ( '' === (string) $slug ) {
		return __( 'не выбрана', 'taxonomy-term-migrator' );
	}
	return isset( $taxonomies[ $slug ] ) ? $taxonomies[ $slug ] : $slug;
};

$ttm_options = array(
	'create_missing_terms'        => array( __( 'Создавать отсутствующие термины в целевой таксономии', 'taxonomy-term-migrator' ), 'Если термина с таким именем в цели нет, он будет создан.' ),
	'transfer_relations'          => array( __( 'Переносить связи товаров', 'taxonomy-term-migrator' ), 'Товары получат соответствующие термины целевой таксономии.' ),
	'remove_old_relations'        => array( __( 'Удалять старые связи после успешного переноса', 'taxonomy-term-migrator' ), 'У товаров снимаются термины донорской таксономии.' ),
	'delete_empty_source_terms'   => array( __( 'Удалять пустые термины в донорской таксономии после переноса', 'taxonomy-term-migrator' ), 'Необратимо: нужно отдельное подтверждение ниже.' ),
	'confirm_delete_terms'        => array( __( 'Подтверждаю удаление пустых терминов', 'taxonomy-term-migrator' ), 'Без этой отметки перенос с удалением не запустится.' ),
	'preserve_slug'               => array( __( 'Сохранять slug термина, если он свободен', 'taxonomy-term-migrator' ), 'Иначе WordPress подберёт новый slug.' ),
	'enable_logging'              => array( __( 'Вести лог операции', 'taxonomy-term-migrator' ), 'Путь к файлу лога появится в отчёте.' ),
	'cleanup_wc_attributes_after' => array( __( 'После переноса: очистить пустые значения атрибутов, пустые глобальные атрибуты и пустые атрибуты на товарах', 'taxonomy-term-migrator' ), 'То же, что «Полная очистка» в разделе «Очистка атрибутов».' ),
);

$ttm_sections = array(
	'overview' => __( 'Обзор', 'taxonomy-term-migrator' ),
	'migrate'  => __( 'Перенос', 'taxonomy-term-migrator' ),
	'cleanup'  => __( 'Очистка атрибутов', 'taxonomy-term-migrator' ),
);
?>
<div class="wrap wcsui-wrap ttm-wrap">
	<h1 class="wcsui-sr"><?php esc_html_e( 'Перенос таксономий', 'taxonomy-term-migrator' ); ?></h1>
	<div class="wcsui">
		<header class="wcsui-top">
			<div class="wcsui-brand">
				<span class="wcsui-logo"><?php echo $ttm_icon( 'logo' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
				<span class="wcsui-brand__name"><?php esc_html_e( 'Перенос таксономий', 'taxonomy-term-migrator' ); ?></span>
				<span class="wcsui-pill"><?php echo esc_html( TTM_VERSION ); ?></span>
			</div>
			<div class="wcsui-top__status">
				<span class="wcsui-dot <?php echo $running ? 'is-on' : 'is-off'; ?>"></span><?php echo $running ? 'Идёт перенос' : 'Перенос не запущен'; ?>
			</div>
			<div class="wcsui-top__actions">
				<a class="wcsui-btn wcsui-btn--yellow" href="#migrate" data-wcsui-go="migrate"><?php esc_html_e( 'Предпросмотр', 'taxonomy-term-migrator' ); ?></a>
			</div>
		</header>
		<div class="wcsui-body">
			<nav class="wcsui-nav" aria-label="Разделы">
				<?php foreach ( $ttm_sections as $ttm_key => $ttm_title ) : ?>
					<a href="#<?php echo esc_attr( $ttm_key ); ?>" class="wcsui-nav__item" data-wcsui-tab="<?php echo esc_attr( $ttm_key ); ?>"><?php echo $ttm_icon( $ttm_key ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( $ttm_title ); ?></span></a>
				<?php endforeach; ?>
			</nav>
			<main class="wcsui-main">
				<div id="ttm-notice" class="ttm-notice" style="display:none;" role="alert"></div>

				<?php /* ---------- Обзор ---------- */ ?>
				<div class="wcsui-panel" data-wcsui-panel="overview">
					<div class="wcsui-panel__head">
						<h2><?php esc_html_e( 'Обзор', 'taxonomy-term-migrator' ); ?></h2>
						<p><?php esc_html_e( 'Перенос терминов и связей товаров между таксономиями WooCommerce. Перед запуском обязательно используйте предпросмотр.', 'taxonomy-term-migrator' ); ?></p>
					</div>

					<div class="wcsui-stats">
						<div class="wcsui-stat wcsui-stat--accent"><div class="wcsui-stat__label">Состояние</div><div class="wcsui-stat__value ttm-stat-text"><?php echo $running ? 'Идёт' : 'Готов'; ?></div><div class="wcsui-stat__sub"><?php echo $running ? 'перенос продолжится на вкладке «Перенос»' : 'перенос не запущен'; ?></div></div>
						<div class="wcsui-stat"><div class="wcsui-stat__label">Таксономий</div><div class="wcsui-stat__value"><?php echo esc_html( number_format_i18n( count( $taxonomies ) ) ); ?></div><div class="wcsui-stat__sub">доступно для выбора</div></div>
						<div class="wcsui-stat"><div class="wcsui-stat__label">Размер батча</div><div class="wcsui-stat__value"><?php echo esc_html( (string) (int) $settings['batch_size'] ); ?></div><div class="wcsui-stat__sub">товаров за проход</div></div>
						<div class="wcsui-stat"><div class="wcsui-stat__label">Лог</div><div class="wcsui-stat__value ttm-stat-text"><?php echo $settings['enable_logging'] ? 'Вкл.' : 'Выкл.'; ?></div><div class="wcsui-stat__sub">запись операций</div></div>
					</div>

					<div class="wcsui-hero">
						<div>
							<div class="wcsui-hero__title">Три шага</div>
							<p>Выберите донорскую и целевую таксономии, посмотрите предпросмотр (ничего не меняет), затем запустите перенос. Остановить его можно в любой момент.</p>
						</div>
						<a class="wcsui-btn wcsui-btn--yellow" href="#migrate" data-wcsui-go="migrate">К переносу</a>
					</div>

					<section class="wcsui-card">
						<header class="wcsui-card__head"><h3>Сохранённые настройки</h3><p>Подставляются в форму при следующем открытии.</p></header>
						<dl class="wcsui-kv">
							<dt><?php esc_html_e( 'Донорская таксономия', 'taxonomy-term-migrator' ); ?></dt><dd><?php echo esc_html( $ttm_label( $settings['source_taxonomy'] ) ); ?></dd>
							<dt><?php esc_html_e( 'Целевая таксономия', 'taxonomy-term-migrator' ); ?></dt><dd><?php echo esc_html( $ttm_label( $settings['target_taxonomy'] ) ); ?></dd>
							<?php foreach ( $ttm_options as $ttm_key => $ttm_opt ) : ?>
								<dt><?php echo esc_html( $ttm_opt[0] ); ?></dt><dd><?php echo ! empty( $settings[ $ttm_key ] ) ? 'да' : 'нет'; ?></dd>
							<?php endforeach; ?>
						</dl>
					</section>
				</div>

				<?php /* ---------- Перенос ---------- */ ?>
				<div class="wcsui-panel" data-wcsui-panel="migrate">
					<div class="wcsui-panel__head">
						<h2><?php esc_html_e( 'Перенос', 'taxonomy-term-migrator' ); ?></h2>
						<p><?php esc_html_e( '«Сохранить настройки» запоминает выбранные таксономии и параметры для следующего визита. Предпросмотр и перенос используют текущие значения формы.', 'taxonomy-term-migrator' ); ?></p>
					</div>

					<form id="ttm-form" class="ttm-form wcsui-form" method="post" action="">
						<section class="wcsui-card">
							<header class="wcsui-card__head"><h3>Таксономии</h3><p>Откуда и куда переносить термины.</p></header>
							<div class="wcsui-row">
								<div class="wcsui-row__text"><label class="wcsui-row__title" for="ttm-source"><?php esc_html_e( 'Донорская таксономия', 'taxonomy-term-migrator' ); ?></label><div class="wcsui-row__desc">Термины и связи берутся отсюда.</div></div>
								<div class="wcsui-row__control">
									<select id="ttm-source" name="source_taxonomy" class="ttm-taxonomy-select" data-placeholder="<?php esc_attr_e( 'Поиск атрибута...', 'taxonomy-term-migrator' ); ?>" <?php disabled( $running ); ?>>
										<option value=""><?php esc_html_e( '— Выберите —', 'taxonomy-term-migrator' ); ?></option>
										<?php foreach ( $taxonomies as $slug => $label ) : ?>
											<option value="<?php echo esc_attr( $slug ); ?>" <?php selected( $settings['source_taxonomy'], $slug ); ?>>
												<?php echo esc_html( $label ); ?>
											</option>
										<?php endforeach; ?>
									</select>
								</div>
							</div>
							<div class="wcsui-row">
								<div class="wcsui-row__text"><label class="wcsui-row__title" for="ttm-target"><?php esc_html_e( 'Целевая таксономия', 'taxonomy-term-migrator' ); ?></label><div class="wcsui-row__desc">Сюда попадут термины и связи товаров.</div></div>
								<div class="wcsui-row__control">
									<select id="ttm-target" name="target_taxonomy" class="ttm-taxonomy-select" data-placeholder="<?php esc_attr_e( 'Поиск атрибута...', 'taxonomy-term-migrator' ); ?>" <?php disabled( $running ); ?>>
										<option value=""><?php esc_html_e( '— Выберите —', 'taxonomy-term-migrator' ); ?></option>
										<?php foreach ( $taxonomies as $slug => $label ) : ?>
											<option value="<?php echo esc_attr( $slug ); ?>" <?php selected( $settings['target_taxonomy'], $slug ); ?>>
												<?php echo esc_html( $label ); ?>
											</option>
										<?php endforeach; ?>
									</select>
								</div>
							</div>
							<div class="wcsui-row">
								<div class="wcsui-row__text"><label class="wcsui-row__title" for="ttm-batch-size"><?php esc_html_e( 'Размер батча', 'taxonomy-term-migrator' ); ?></label><div class="wcsui-row__desc"><?php esc_html_e( 'Товаров за один AJAX-проход.', 'taxonomy-term-migrator' ); ?></div></div>
								<div class="wcsui-row__control">
									<select id="ttm-batch-size" name="batch_size" class="wcsui-input wcsui-select" <?php disabled( $running ); ?>>
										<?php foreach ( array( 50, 100, 250, 500 ) as $size ) : ?>
											<option value="<?php echo esc_attr( (string) $size ); ?>" <?php selected( (int) $settings['batch_size'], $size ); ?>>
												<?php echo esc_html( (string) $size ); ?>
											</option>
										<?php endforeach; ?>
									</select>
								</div>
							</div>
						</section>

						<section class="wcsui-card ttm-checkboxes">
							<header class="wcsui-card__head"><h3><?php esc_html_e( 'Режим переноса', 'taxonomy-term-migrator' ); ?></h3><p>Что делать с терминами и связями во время переноса.</p></header>
							<?php foreach ( $ttm_options as $ttm_key => $ttm_opt ) : ?>
								<?php
								$ttm_row_class = 'wcsui-row';
								$ttm_row_style = '';
								$ttm_id        = '';
								if ( 'delete_empty_source_terms' === $ttm_key ) {
									$ttm_id = 'ttm-delete-terms';
								} elseif ( 'confirm_delete_terms' === $ttm_key ) {
									$ttm_id         = 'ttm-confirm-delete';
									$ttm_row_class .= ' ttm-confirm-delete ttm-row-sub';
									$ttm_row_style  = $settings['delete_empty_source_terms'] ? '' : 'display:none;';
								}
								?>
								<div class="<?php echo esc_attr( $ttm_row_class ); ?>"<?php echo $ttm_row_style ? ' style="' . esc_attr( $ttm_row_style ) . '"' : ''; ?>>
									<div class="wcsui-row__text"><div class="wcsui-row__title"><?php echo esc_html( $ttm_opt[0] ); ?></div><div class="wcsui-row__desc"><?php echo esc_html( $ttm_opt[1] ); ?></div></div>
									<div class="wcsui-row__control"><?php echo $ttm_switch( $ttm_key, ! empty( $settings[ $ttm_key ] ), $running, $ttm_id ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
								</div>
							<?php endforeach; ?>
						</section>

						<div class="wcsui-savebar ttm-actions">
							<button type="button" class="wcsui-btn wcsui-btn--ghost" id="ttm-stop" <?php disabled( ! $running ); ?>>
								<?php esc_html_e( 'Остановить процесс', 'taxonomy-term-migrator' ); ?>
							</button>
							<button type="button" class="wcsui-btn wcsui-btn--ghost" id="ttm-save" <?php disabled( $running ); ?>>
								<?php esc_html_e( 'Сохранить настройки', 'taxonomy-term-migrator' ); ?>
							</button>
							<button type="button" class="wcsui-btn wcsui-btn--ghost" id="ttm-preview" <?php disabled( $running ); ?>>
								<?php esc_html_e( 'Предпросмотр', 'taxonomy-term-migrator' ); ?>
							</button>
							<button type="button" class="wcsui-btn wcsui-btn--yellow" id="ttm-start" <?php disabled( $running ); ?>>
								<?php esc_html_e( 'Запустить перенос', 'taxonomy-term-migrator' ); ?>
							</button>
						</div>
					</form>

					<section id="ttm-progress" class="wcsui-card ttm-progress" style="display:none;">
						<header class="wcsui-card__head"><h3><?php esc_html_e( 'Прогресс', 'taxonomy-term-migrator' ); ?></h3></header>
						<div class="wcsui-card__body">
							<div class="ttm-progress-bar"><div class="ttm-progress-fill" style="width:0%;"></div></div>
							<p class="ttm-progress-text">0 / 0</p>
						</div>
					</section>

					<section id="ttm-preview-panel" class="wcsui-card ttm-panel" style="display:none;">
						<header class="wcsui-card__head"><h3><?php esc_html_e( 'Предпросмотр', 'taxonomy-term-migrator' ); ?></h3><p>Ничего не изменено. Проверьте таблицу перед запуском.</p></header>
						<div id="ttm-preview-summary" class="ttm-summary"></div>
						<div class="ttm-table-wrap wcsui-table-wrap">
							<table class="wcsui-table ttm-preview-table">
								<thead>
									<tr>
										<th><?php esc_html_e( 'Донорский термин', 'taxonomy-term-migrator' ); ?></th>
										<th><?php esc_html_e( 'Slug', 'taxonomy-term-migrator' ); ?></th>
										<th><?php esc_html_e( 'Целевой термин', 'taxonomy-term-migrator' ); ?></th>
										<th><?php esc_html_e( 'Статус', 'taxonomy-term-migrator' ); ?></th>
									</tr>
								</thead>
								<tbody id="ttm-preview-rows"></tbody>
							</table>
						</div>
					</section>

					<section id="ttm-report" class="wcsui-card ttm-panel ttm-report" style="display:none;">
						<header class="wcsui-card__head"><h3><?php esc_html_e( 'Отчёт', 'taxonomy-term-migrator' ); ?></h3></header>
						<div id="ttm-report-content" class="wcsui-card__body"></div>
					</section>
				</div>

				<?php /* ---------- Очистка ---------- */ ?>
				<div class="wcsui-panel" data-wcsui-panel="cleanup">
					<div class="wcsui-panel__head">
						<h2><?php esc_html_e( 'Очистка атрибутов WooCommerce', 'taxonomy-term-migrator' ); ?></h2>
						<p><?php esc_html_e( 'Пустое значение — термин без товаров (count = 0) или атрибут на товаре без выбранных значений.', 'taxonomy-term-migrator' ); ?></p>
					</div>

					<div class="wcsui-alert">
						<?php esc_html_e( 'Очистка глобальных атрибутов (pa_*) и пустых строк на вкладке «Атрибуты» у товаров (например, пустой Color). Перед запуском сделайте резервную копию.', 'taxonomy-term-migrator' ); ?>
					</div>

					<section class="wcsui-card ttm-attribute-cleanup">
						<header class="wcsui-card__head"><h3>Действия</h3><p>Каждое действие спросит подтверждение и необратимо.</p></header>
						<div class="wcsui-row">
							<div class="wcsui-row__text"><div class="wcsui-row__title"><?php esc_html_e( 'Удалить пустые значения атрибутов', 'taxonomy-term-migrator' ); ?></div><div class="wcsui-row__desc">Значения pa_*, не привязанные ни к одному товару.</div></div>
							<div class="wcsui-row__control"><button type="button" class="wcsui-btn wcsui-btn--ghost-dark" id="ttm-delete-empty-terms" <?php disabled( $running ); ?>>Удалить</button></div>
						</div>
						<div class="wcsui-row">
							<div class="wcsui-row__text"><div class="wcsui-row__title"><?php esc_html_e( 'Удалить атрибуты без значений или если все значения пустые', 'taxonomy-term-migrator' ); ?></div><div class="wcsui-row__desc">Глобальные атрибуты и их таксономии удаляются безвозвратно.</div></div>
							<div class="wcsui-row__control"><button type="button" class="wcsui-btn wcsui-btn--ghost-dark" id="ttm-delete-empty-attributes" <?php disabled( $running ); ?>>Удалить</button></div>
						</div>
						<div class="wcsui-row">
							<div class="wcsui-row__text"><div class="wcsui-row__title"><?php esc_html_e( 'Удалить пустые атрибуты с товаров', 'taxonomy-term-migrator' ); ?></div><div class="wcsui-row__desc">Строки на вкладке «Атрибуты» товара без выбранных значений.</div></div>
							<div class="wcsui-row__control"><button type="button" class="wcsui-btn wcsui-btn--ghost-dark" id="ttm-cleanup-products" <?php disabled( $running ); ?>>Очистить</button></div>
						</div>
						<div class="wcsui-row">
							<div class="wcsui-row__text"><div class="wcsui-row__title"><?php esc_html_e( 'Полная очистка (всё сразу)', 'taxonomy-term-migrator' ); ?></div><div class="wcsui-row__desc">Три действия выше по очереди.</div></div>
							<div class="wcsui-row__control"><button type="button" class="wcsui-btn wcsui-btn--dark" id="ttm-full-cleanup" <?php disabled( $running ); ?>>Выполнить</button></div>
						</div>

						<div id="ttm-cleanup-progress" class="ttm-cleanup-progress" style="display:none;" aria-live="polite">
							<p class="ttm-cleanup-title"><strong></strong></p>
							<p class="ttm-cleanup-status"></p>
							<div class="ttm-progress-bar ttm-cleanup-progress-bar">
								<div class="ttm-progress-fill ttm-cleanup-progress-fill" style="width:0%;"></div>
							</div>
							<p class="ttm-cleanup-progress-text">0 / 0</p>
						</div>

						<div id="ttm-cleanup-report" class="ttm-cleanup-report" style="display:none;" role="status">
							<h3><?php esc_html_e( 'Очистка завершена', 'taxonomy-term-migrator' ); ?></h3>
							<div id="ttm-cleanup-report-content"></div>
						</div>
					</section>
				</div>
			</main>
		</div>
	</div>
</div>
