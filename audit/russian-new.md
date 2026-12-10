# Russian language pack — keys added or changed

Generated (UTC): 2026-12-10 13:14  
Reference: e107inc/e107 master `8e098c9c378225c8e0d1685e8f28fe4a89684258`

Line breaks inside values are shown as `\n`; `<` is escaped as `\<` so HTML tags stay visible.


## e107_languages/Russian/Russian.php

### Russian.php · LAN_META_DESCRIPTION · added
EN: Meta Description  
RU: Meta Description


## e107_languages/Russian/admin/lan_admin.php

### lan_admin.php · LAN_UI_INVALID_TOKEN_ERROR · added
EN: Unauthorized access - invalid or missing security token.  
RU: Несанкционированный доступ - неверный или отсутствующий токен безопасности.

### lan_admin.php · LAN_UI_CHANGE_REFUSED_NO_ARCHIVE · added
EN: Record [x] was left as it was: its previous values could not be recorded in Admin History.  
RU: Запись [x] оставлена без изменений: ее предыдущие значения не удалось сохранить в истории администрирования.

### lan_admin.php · LAN_UI_HISTORY_UTF8_SUBSTITUTED · added
EN: Record [x] holds bytes that are not valid text. The Admin History copy has them replaced, so restoring this record would not put the original bytes back.  
RU: Запись [x] содержит байты, которые не являются корректным текстом. В копии в истории администрирования они заменены, поэтому восстановление этой записи не вернет исходные байты.

### lan_admin.php · LAN_UI_DELETE_REFUSED_NO_ARCHIVE · added
EN: Record [x] was not deleted: the deletion could not be recorded in Admin History.  
RU: Запись [x] не удалена: удаление не удалось сохранить в истории администрирования.

### lan_admin.php · LAN_HISTORY · added
EN: History  
RU: История

### lan_admin.php · LAN_EMULATION_MODE · added
EN: Permission Emulation Mode  
RU: Режим эмуляции прав

### lan_admin.php · LAN_EMULATION_EMULATING · added
EN: Emulating:  
RU: Эмуляция:

### lan_admin.php · LAN_EMULATION_USERCLASSES · added
EN: User Classes:  
RU: Классы пользователей:

### lan_admin.php · LAN_EMULATION_ADMINPERMS · added
EN: Admin Permissions:  
RU: Права администратора:

### lan_admin.php · LAN_EMULATION_TEMPORARY · added
EN: Permission emulation is temporary. Your identity is unchanged, and emulation ends when you log out.  
RU: Эмуляция прав временная. Ваша учетная запись не меняется, а эмуляция завершается при выходе из системы.

### lan_admin.php · LAN_EMULATION_STOP · added
EN: Stop Emulating  
RU: Остановить эмуляцию

### lan_admin.php · ADLAN_PRIVACY_TIER_DARK_NO_CONTACT · added
EN: This site's privacy tier is Dark, so e107 does not contact e107.org or the e107 project's download sites. The tier is set in Admin -> Settings -> Privacy.  
RU: Уровень конфиденциальности этого сайта — «Без соединения с e107.org», поэтому e107 не обращается к e107.org и к сайтам загрузок проекта e107. Уровень задается в разделе Админпанель -> Настройки -> Конфиденциальность.

### lan_admin.php · ADLAN_PRIVACY_PAGE · added
EN: Privacy  
RU: Конфиденциальность

### lan_admin.php · ADLAN_PRIVACY_PAGE_DESCRIPTION · added
EN: Set when e107 may contact the e107 project  
RU: Укажите, когда e107 может обращаться к проекту e107


## e107_languages/Russian/admin/lan_admin_log.php

### lan_admin_log.php · RL_LAN_136 · added
EN: User navigation trail  
RU: Путь навигации пользователя


## e107_languages/Russian/admin/lan_banlist.php

### lan_banlist.php · BANLAN_ENTRY_FORMATS · added
EN: An address (10.77.66.65, 2001:db8::1), a range (10.77.66.0/24, 10.77.66.1-10.77.66.100, 10.77.66.*, 2001:db8::/32), an email address (user@example.com, *@example.com) or a host name pattern (*.example.com)  
RU: Адрес (10.77.66.65, 2001:db8::1), диапазон (10.77.66.0/24, 10.77.66.1-10.77.66.100, 10.77.66.*, 2001:db8::/32), адрес эл. почты (user@example.com, *@example.com) или шаблон имени хоста (*.example.com)

### lan_banlist.php · BANLAN_ENTRY_INVALID · added
EN: This entry is not an address, a range, an email address or a host name pattern, so nothing would enforce it. It was not saved. A CIDR block starts at its network address: 10.77.66.0/24, not 10.77.66.65/24.  
RU: Эта запись не является адресом, диапазоном, адресом эл. почты или шаблоном имени хоста, поэтому применить ее невозможно. Она не сохранена. Блок CIDR начинается с адреса сети: 10.77.66.0/24, а не 10.77.66.65/24.

### lan_banlist.php · BANLAN_ENTRY_COVERS_YOU · added
EN: This range includes your own address, [x], so saving it would lock you out of this site. It was not saved. Add your address to the whitelist first if you mean it.  
RU: Этот диапазон включает Ваш собственный адрес [x], поэтому его сохранение закрыло бы Вам доступ к сайту. Он не сохранен. Если это намеренно, сначала добавьте свой адрес в белый список.

### lan_banlist.php · BANLAN_ENTRY_NOT_ENFORCED · added
EN: Not enforced  
RU: Не применяется


## e107_languages/Russian/admin/lan_cpage.php

### lan_cpage.php · CUSLAN_83 · added
EN: Will be listed in the Menu-Manager under this name or may be called using {CMENU=name} in your theme. Must use ASCII characters only and be all lowercase.  
RU: Будет отображаться в менеджере меню под этим именем или может быть вызвано в Вашей теме с помощью {CMENU=name}. Допускаются только символы ASCII в нижнем регистре.

### lan_cpage.php · CUSLAN_84 · added
EN: Caption displayed on the menu item.  
RU: Заголовок, отображаемый в пункте меню.

### lan_cpage.php · CUSLAN_85 · added
EN: Leave blank to use the default  
RU: Оставьте пустым, чтобы использовать значение по умолчанию

### lan_cpage.php · CUSLAN_86 · added
EN: Leave blank to use the corresponding page  
RU: Оставьте пустым, чтобы использовать соответствующую страницу

### lan_cpage.php · CUSLAN_87 · added
EN: Page Count  
RU: Количество страниц


## e107_languages/Russian/admin/lan_db.php

### lan_db.php · DBLAN_HTTP_CONTENT · added
EN: Content over http://  
RU: Контент через http://

### lan_db.php · DBLAN_HTTP_CONTENT_HELP · added
EN: List the tables whose content still embeds this site's own address over http://, which browsers block or warn about on an HTTPS site. Nothing is changed.  
RU: Показать таблицы, контент которых все еще встраивает собственный адрес этого сайта через http://, что браузеры блокируют или помечают предупреждением на сайте с HTTPS. Ничего не изменяется.

### lan_db.php · DBLAN_HTTP_CONTENT_FOUND · added
EN: Content still embeds one of [y] in: [x]. Those entries need editing by hand to use https:// or a relative address.  
RU: Контент все еще встраивает один из адресов [y] в: [x]. Эти записи нужно вручную отредактировать, чтобы использовать https:// или относительный адрес.

### lan_db.php · DBLAN_HTTP_CONTENT_NONE · added
EN: No content in [x] embeds this site's own address over http://. Other plugin tables and theme files were not checked.  
RU: Ни один контент в [x] не встраивает собственный адрес этого сайта через http://. Таблицы других плагинов и файлы тем не проверялись.


## e107_languages/Russian/admin/lan_db_verify.php

### lan_db_verify.php · DBVLAN_17 · added
EN: Storage engine should be [x] but is [y]  
RU: Движок хранения должен быть [x], а сейчас [y]

### lan_db_verify.php · DBVLAN_18 · added
EN: Character set should be [x] but is [y]  
RU: Набор символов должен быть [x], а сейчас [y]

### lan_db_verify.php · DBVLAN_27 · added
EN: Table inconsistency  
RU: Несоответствие таблицы

### lan_db_verify.php · DBVLAN_28 · added
EN: Not applicable  
RU: Не применимо

### lan_db_verify.php · DBVLAN_RESULT_INCOMPLETE · added
EN: Some tables could not be checked, so this result is incomplete. Enable debug mode for the reason.  
RU: Некоторые таблицы не удалось проверить, поэтому результат неполный. Включите режим отладки, чтобы узнать причину.

### lan_db_verify.php · DBVLAN_EXTENDED_FIELD_REFUSED · added
EN: Column [x] was not checked: Database check could not build user_extended with it added.  
RU: Столбец [x] не проверен: проверка БД не смогла построить user_extended с добавленным столбцом.

### lan_db_verify.php · DBVLAN_INDEX_REDUNDANT · added
EN: Redundant index  
RU: Избыточный индекс

### lan_db_verify.php · DBVLAN_INDEX_REDUNDANT_NOTE · added
EN: Duplicates the FULLTEXT index [x]; the schema declares that one, so this one can be removed.  
RU: Дублирует индекс FULLTEXT [x]; схема объявляет именно его, поэтому этот индекс можно удалить.


## e107_languages/Russian/admin/lan_history.php

### lan_history.php · LAN_HISTORY_TABLE · new file
EN: Table  
RU: Таблица

### lan_history.php · LAN_HISTORY_ACTION · new file
EN: Action  
RU: Действие

### lan_history.php · LAN_HISTORY_CHANGED_DATA · new file
EN: Changed Data  
RU: Измененные данные

### lan_history.php · LAN_HISTORY_RESTORE_COLUMN · new file
EN: Restored  
RU: Восстановлено

### lan_history.php · LAN_HISTORY_RESTORE · new file
EN: Restore  
RU: Восстановить

### lan_history.php · LAN_HISTORY_RESTORE_RECORD_BUTTON · new file
EN: Restore this record  
RU: Восстановить эту запись

### lan_history.php · LAN_HISTORY_HELP_INTRO · new file
EN: This page allows you to view the \<strong>history of changes\</strong> made to records in the system and restore records to a previous state when needed.  
RU: На этой странице можно просмотреть \<strong>историю изменений\</strong> записей в системе и при необходимости восстановить записи в прежнем состоянии.

### lan_history.php · LAN_HISTORY_HELP_FEATURES · new file
EN: Features of this page:  
RU: Возможности этой страницы:

### lan_history.php · LAN_HISTORY_HELP_VIEW · new file
EN: \<strong>View Changes:\</strong> See details of updates and deletions, including who made the changes and when.  
RU: \<strong>Просмотр изменений:\</strong> подробности обновлений и удалений, включая то, кто и когда внес изменения.

### lan_history.php · LAN_HISTORY_HELP_REVERT · new file
EN: \<strong>Revert Changes:\</strong> Restore a record to its earlier version, undoing accidental or undesired modifications.  
RU: \<strong>Отмена изменений:\</strong> восстановление записи в предыдущей версии с отменой случайных или нежелательных изменений.

### lan_history.php · LAN_HISTORY_HELP_AUDIT · new file
EN: \<strong>Audit Trail:\</strong> Track all actions performed on records for accountability and transparency.  
RU: \<strong>Журнал аудита:\</strong> отслеживание всех действий с записями для подотчетности и прозрачности.

### lan_history.php · LAN_HISTORY_HELP_FILTERS · new file
EN: Use the filters to narrow down the history logs or locate specific changes. If a record can be restored, an option will be available in the Options menu.  
RU: Используйте фильтры, чтобы сузить историю или найти конкретные изменения. Если запись можно восстановить, соответствующий пункт будет доступен в меню «Опции».


## e107_languages/Russian/admin/lan_image.php

### lan_image.php · IMALAN_191 · added
EN: Image Alt Text  
RU: Альтернативный текст изображения

### lan_image.php · IMALAN_192 · added
EN: Credits  
RU: Благодарности

### lan_image.php · IMALAN_193 · added
EN: Expiry Date  
RU: Дата окончания


## e107_languages/Russian/admin/lan_lancheck.php

### lan_lancheck.php · LANG_LAN_156 · added
EN: [x] missing file(s)  
RU: Отсутствующих файлов: [x]

### lan_lancheck.php · LANG_LAN_157 · added
EN: [x] missing/invalid phrase(s)  
RU: Отсутствующих/неверных фраз: [x]

### lan_lancheck.php · LANG_LAN_158 · added
EN: [x] file(s) with BOM/illegal characters  
RU: Файлов с BOM/недопустимыми символами: [x]

### lan_lancheck.php · LANG_LAN_159 · added
EN: [x] non-UTF8 phrase(s)  
RU: Фраз не в UTF-8: [x]

### lan_lancheck.php · LANG_LAN_PARSE_ERRORS · added
EN: [x] file(s) PHP cannot parse  
RU: Файлов, которые PHP не может разобрать: [x]

### lan_lancheck.php · LANG_LAN_160 · added
EN: Tip: open the [x] tab to see the affected files/keys. Enable [y] in [z] to bypass this check and generate the pack anyway.  
RU: Совет: откройте вкладку [x], чтобы увидеть затронутые файлы/ключи. Включите [y] в [z], чтобы пропустить эту проверку и все равно создать пакет.


## e107_languages/Russian/admin/lan_log_messages.php

### lan_log_messages.php · LAN_AUDIT_LOG_025 · added
EN: User navigation trail  
RU: Путь навигации пользователя

### lan_log_messages.php · LAN_AL_PLUGMAN_05 · added
EN: Plugin files deleted  
RU: Файлы плагина удалены

### lan_log_messages.php · LAN_AL_USET_102 · added
EN: Admin started permission emulation of another user  
RU: Администратор начал эмуляцию прав другого пользователя

### lan_log_messages.php · LAN_AL_USET_103 · added
EN: Admin stopped permission emulation of another user  
RU: Администратор завершил эмуляцию прав другого пользователя

### lan_log_messages.php · LAN_AL_CSRF_01 · added
EN: POST request carried no security token  
RU: POST-запрос не содержал токен безопасности


## e107_languages/Russian/admin/lan_newspost.php

### lan_newspost.php · LAN_NEWS_113 · added
EN: Limit to self-authored news posts only  
RU: Ограничить только собственными новостями

### lan_newspost.php · LAN_NEWS_114 · added
EN: Enable this preference to restrict group members from viewing and editing news posts authored by other administrators.  
RU: Включите этот параметр, чтобы участники группы не могли просматривать и редактировать новости, созданные другими администраторами.


## e107_languages/Russian/admin/lan_plugin.php

### lan_plugin.php · EPL_ADLAN_DELETE_FILES_REFUSED_NO_FOLDER · added
EN: Nothing was deleted, because the plugin's folder was not found.  
RU: Ничего не удалено, так как папка плагина не найдена.

### lan_plugin.php · EPL_ADLAN_DELETE_FILES_REFUSED_INSTALLED · added
EN: Nothing was deleted, because the plugin is installed. Uninstall it first; the uninstall screen can delete its files as well.  
RU: Ничего не удалено, так как плагин установлен. Сначала удалите его; на экране удаления можно также удалить его файлы.

### lan_plugin.php · EPL_ADLAN_DELETE_FILES_PARTLY_LEFT · added
EN: Some files in [x] could not be deleted. Check the permissions of that folder and of what is left in it.  
RU: Некоторые файлы в [x] не удалось удалить. Проверьте права доступа к этой папке и к тому, что в ней осталось.


## e107_languages/Russian/admin/lan_prefs.php

### lan_prefs.php · PRFLAN_MULTI_LOGIN_NEEDS_DATABASE_UPDATE · added
EN: This has no effect until the core database structure update has been run.  
RU: Это не действует, пока не выполнено обновление структуры базы данных ядра.

### lan_prefs.php · PRFLAN_SESSION_SAVE_METHOD_DATABASE · added
EN: Database  
RU: База данных

### lan_prefs.php · PRFLAN_SESSION_SAVE_METHOD_HELP · added
EN: Where visitors' sessions are kept. With files, one visitor's pages load one after another; without locking, they load side by side and the page that finishes last saves the session.  
RU: Где хранятся сессии посетителей. При хранении в файлах страницы одного посетителя загружаются по очереди; без блокировки они загружаются параллельно, и сессию сохраняет страница, которая завершится последней.

### lan_prefs.php · PRFLAN_SESSION_SAVE_METHOD_FILES · added
EN: Files  
RU: Файлы

### lan_prefs.php · PRFLAN_SESSION_SAVE_METHOD_NONBLOCKING · added
EN: Files, without locking  
RU: Файлы, без блокировки

### lan_prefs.php · PRFLAN_SESSION_SAVE_METHOD_NONBLOCKING_UNREACHABLE · added
EN: PHP's open_basedir keeps e107 out of the session directory, so sessions are kept in files with locking.  
RU: Параметр PHP open_basedir не дает e107 доступа к каталогу сессий, поэтому сессии хранятся в файлах с блокировкой.

### lan_prefs.php · PRFLAN_287 · added
EN: Display debug button in admin area navigation bar  
RU: Показывать кнопку отладки на панели навигации админпанели

### lan_prefs.php · PRFLAN_290 · added
EN: Update channel  
RU: Канал обновлений

### lan_prefs.php · PRFLAN_291 · added
EN: The Development Preview channel includes alpha, beta and release-candidate versions. Leave on Stable for production sites.  
RU: Канал Development Preview включает альфа-, бета-версии и релиз-кандидаты. Для рабочих сайтов оставьте Stable.

### lan_prefs.php · PRFLAN_292 · added
EN: Stable  
RU: Stable

### lan_prefs.php · PRFLAN_293 · added
EN: Development Preview  
RU: Development Preview

### lan_prefs.php · PRFLAN_299 · added
EN: Session cookie SameSite  
RU: SameSite для cookie сессии

### lan_prefs.php · PRFLAN_300 · added
EN: Controls whether the browser sends the session cookie on a request that started from another site. Lax is the safe default: the cookie still travels with an ordinary link into this site, but not with a form another site posts here.\\nChoose None if a payment gateway, single sign-on provider or similar has to post to this site and be recognised as the logged-in visitor; it requires SSL and falls back to Lax without it. Strict also drops the cookie on inbound links, so a visitor following a link from elsewhere arrives logged out.  
RU: Определяет, отправляет ли браузер cookie сессии с запросом, который начался на другом сайте. Lax — безопасное значение по умолчанию: cookie по-прежнему передается при обычном переходе по ссылке на этот сайт, но не с формой, которую сюда отправляет другой сайт.\\nВыберите None, если платежный шлюз, провайдер единого входа или подобный сервис должен отправлять данные на этот сайт и распознаваться как вошедший посетитель; это требует SSL, а без него используется Lax. Strict также не передает cookie при входящих ссылках, поэтому посетитель, перешедший по ссылке с другого сайта, окажется не авторизованным.

### lan_prefs.php · PRFLAN_301 · added
EN: Lax (recommended)  
RU: Lax (рекомендуется)

### lan_prefs.php · PRFLAN_302 · added
EN: Strict  
RU: Strict

### lan_prefs.php · PRFLAN_303 · added
EN: None (requires SSL)  
RU: None (требуется SSL)

### lan_prefs.php · PRFLAN_304 · added
EN: Do not set  
RU: Не устанавливать

### lan_prefs.php · PRFLAN_315 · added
EN: Seconds to answer the code  
RU: Секунд на ввод кода

### lan_prefs.php · PRFLAN_316 · added
EN: How long a visitor has between the code being drawn and the form being submitted. Each code may be answered once, right or wrong, so a short window is not a second chance. Raise it if visitors using a magnifier or a screen reader report that the code has expired by the time they submit.  
RU: Сколько времени у посетителя есть между показом кода и отправкой формы. На каждый код можно ответить один раз, верно или неверно, поэтому короткий интервал не дает второй попытки. Увеличьте его, если посетители, использующие экранную лупу или программу чтения с экрана, сообщают, что код истекает до отправки.

### lan_prefs.php · PRFLAN_317 · added
EN: Answer from the same address  
RU: Ответ с того же адреса

### lan_prefs.php · PRFLAN_318 · added
EN: Refuse a code answered from a different network address than it was drawn to. It stops a code being solved elsewhere and passed on, and it also refuses a genuine visitor whose address changes between the two requests, which happens on mobile data, on carrier-grade NAT, with rotating IPv6 privacy addresses and over Tor.  
RU: Отклонять код, на который ответили с другого сетевого адреса, чем тот, для которого он был показан. Это не позволяет решить код в другом месте и передать его, но также отклоняет настоящего посетителя, чей адрес меняется между двумя запросами, что бывает в мобильных сетях, при CGNAT, с меняющимися приватными адресами IPv6 и в Tor.


## e107_languages/Russian/admin/lan_privacy.php

### lan_privacy.php · LAN_PRIVACY_TIER · new file
EN: Privacy tier  
RU: Уровень конфиденциальности

### lan_privacy.php · LAN_PRIVACY_TIER_HELP · new file
EN: The privacy tier governs the requests e107 itself makes to e107.org and to the e107 project's download sites. It governs nothing else.  
RU: Уровень конфиденциальности определяет запросы, которые сама e107 отправляет на e107.org и на сайты загрузок проекта e107. Больше он ничего не определяет.

### lan_privacy.php · LAN_PRIVACY_TIER_FUNCTIONAL · new file
EN: Functional  
RU: Соединения с e107.org разрешены

### lan_privacy.php · LAN_PRIVACY_TIER_FUNCTIONAL_HELP · new file
EN: e107 contacts e107.org and the e107 project's download sites when an administrator asks for something that needs them, and automatically for whatever is switched on below. Saving this tier in place of another sends one core update check to e107.org, to test the connection.  
RU: e107 обращается к e107.org и к сайтам загрузок проекта e107, когда администратор запрашивает что-то, что их требует, а также автоматически для всего, что включено ниже. Сохранение этого уровня вместо другого отправляет на e107.org одну проверку обновлений ядра, чтобы проверить соединение.

### lan_privacy.php · LAN_PRIVACY_TIER_DARK · new file
EN: Dark  
RU: Без соединения с e107.org

### lan_privacy.php · LAN_PRIVACY_TIER_DARK_HELP · new file
EN: e107 never contacts e107.org or the e107 project's download sites, whatever is switched on below and whatever an administrator asks for. Whatever needs them stops working, such as update checks and finding plugins, themes and language packs.  
RU: e107 никогда не обращается к e107.org и к сайтам загрузок проекта e107, что бы ни было включено ниже и что бы ни запрашивал администратор. Все, что их требует, перестает работать, например проверка обновлений и поиск плагинов, тем и языковых пакетов.

### lan_privacy.php · LAN_PRIVACY_TIER_REFUSED · new file
EN: Nothing was saved: choose one of the privacy tiers listed.  
RU: Ничего не сохранено: выберите один из перечисленных уровней конфиденциальности.

### lan_privacy.php · LAN_PRIVACY_SET_IN_PREFERENCES · new file
EN: Set in [Admin -> Preferences -> Advanced Features].  
RU: Задается в разделе [Админпанель -> Параметры -> Расширенные возможности].

### lan_privacy.php · LAN_PRIVACY_STATE_ALLOWED · new file
EN: Allowed  
RU: Разрешено

### lan_privacy.php · LAN_PRIVACY_STATE_DARK · new file
EN: Off: Dark tier  
RU: Выкл.: уровень «Без соединения с e107.org»

### lan_privacy.php · LAN_PRIVACY_STATE_SWITCHED_OFF · new file
EN: Automatic: off  
RU: Автоматически: выкл.

### lan_privacy.php · LAN_PRIVACY_LAST_ATTEMPT · new file
EN: Last attempt  
RU: Последняя попытка

### lan_privacy.php · LAN_PRIVACY_NONE_RECORDED · new file
EN: None recorded  
RU: Нет записей

### lan_privacy.php · LAN_PRIVACY_ATTEMPT_SUCCEEDED · new file
EN: Succeeded  
RU: Успешно

### lan_privacy.php · LAN_PRIVACY_ATTEMPT_FAILED · new file
EN: Failed  
RU: Ошибка

### lan_privacy.php · LAN_PRIVACY_REASON_DNS · new file
EN: A name lookup (DNS) failed.  
RU: Не удалось разрешить имя (DNS).

### lan_privacy.php · LAN_PRIVACY_REASON_CONNECT · new file
EN: No connection could be opened.  
RU: Не удалось установить соединение.

### lan_privacy.php · LAN_PRIVACY_REASON_TIMEOUT · new file
EN: The request timed out.  
RU: Истекло время ожидания запроса.

### lan_privacy.php · LAN_PRIVACY_REASON_TLS · new file
EN: The secure connection (TLS) failed.  
RU: Не удалось установить защищенное соединение (TLS).

### lan_privacy.php · LAN_PRIVACY_REASON_HTTP · new file
EN: The answer came with HTTP status [x].  
RU: Ответ пришел с HTTP-статусом [x].

### lan_privacy.php · LAN_PRIVACY_REASON_EMPTY · new file
EN: The answer was empty.  
RU: Ответ был пустым.

### lan_privacy.php · LAN_PRIVACY_REASON_UNRESOLVED · new file
EN: The address's name could not be looked up, or the address leads somewhere e107 does not fetch from, such as a private network.  
RU: Не удалось разрешить имя адреса, или адрес ведет туда, откуда e107 не загружает данные, например в частную сеть.

### lan_privacy.php · LAN_PRIVACY_REASON_FAILED · new file
EN: No further detail is available.  
RU: Дополнительные сведения недоступны.

### lan_privacy.php · LAN_PRIVACY_CONNECTIVITY · new file
EN: Connection to e107.org  
RU: Соединение с e107.org

### lan_privacy.php · LAN_PRIVACY_CONNECTIVITY_LAST_SUCCESS · new file
EN: Last successful contact with e107.org  
RU: Последнее успешное обращение к e107.org

### lan_privacy.php · LAN_PRIVACY_CONNECTIVITY_TEST · new file
EN: Test Now  
RU: Проверить сейчас

### lan_privacy.php · LAN_PRIVACY_CONNECTIVITY_TEST_HELP · new file
EN: Sends one core update check to e107.org and shows how it went.  
RU: Отправляет на e107.org одну проверку обновлений ядра и показывает результат.

### lan_privacy.php · LAN_PRIVACY_CONNECTION_CONFIRMED · new file
EN: Connection to e107.org confirmed.  
RU: Соединение с e107.org подтверждено.

### lan_privacy.php · LAN_PRIVACY_CONNECTION_TEST_FAILED · new file
EN: The test request to e107.org failed.  
RU: Тестовый запрос к e107.org не удался.

### lan_privacy.php · LAN_PRIVACY_CONNECTION_BLOCKED · new file
EN: Outbound requests to e107.org are blocked by your host. Your selection is saved, but nothing will reach e107.org until connectivity is restored.  
RU: Исходящие запросы к e107.org блокируются Вашим хостингом. Ваш выбор сохранен, но ничего не дойдет до e107.org, пока соединение не будет восстановлено.

### lan_privacy.php · LAN_PRIVACY_CONTACTS · new file
EN: What e107 Contacts  
RU: К чему обращается e107

### lan_privacy.php · LAN_PRIVACY_CONTACTS_INTRO · new file
EN: These are the requests e107 itself makes to e107.org and to the e107 project's download sites. Each lets the server see the IP address this site connects from, as any request does. None sends this site's name or web address; the list says what each does send.  
RU: Это запросы, которые сама e107 отправляет на e107.org и на сайты загрузок проекта e107. Каждый позволяет серверу увидеть IP-адрес, с которого подключается этот сайт, как и любой запрос. Ни один не передает название или веб-адрес этого сайта; в списке указано, что передает каждый.

### lan_privacy.php · LAN_PRIVACY_CONTACTS_REQUEST · new file
EN: Request  
RU: Запрос

### lan_privacy.php · LAN_PRIVACY_CONTACTS_ADDRESS · new file
EN: Address  
RU: Адрес

### lan_privacy.php · LAN_PRIVACY_CONTACTS_SENDS · new file
EN: What it sends  
RU: Что передается

### lan_privacy.php · LAN_PRIVACY_CONTACTS_TRIGGER · new file
EN: When it is sent  
RU: Когда отправляется

### lan_privacy.php · LAN_PRIVACY_NOT_GOVERNED · new file
EN: The privacy tier governs none of the following. e107 contacts the hosts an administrator has set up, such as a mail server, a login provider or the sites the Newsfeeds plugin reads, as they are set up; each is changed where it was set up. What a visitor's browser loads, such as libraries, fonts, video embeds and social widgets, depends on the themes, plugins and content in use, and on whether e107's own libraries come from a content delivery network (CDN), which is set in Admin -> Preferences -> Libraries. Requests a plugin or theme makes on its own are that plugin's or theme's to control.  
RU: Уровень конфиденциальности не определяет ничего из следующего. e107 обращается к хостам, настроенным администратором, например к почтовому серверу, провайдеру входа или сайтам, которые читает плагин ленты новостей, так, как они настроены; каждый из них меняется там, где был настроен. То, что загружает браузер посетителя, например библиотеки, шрифты, встроенные видео и виджеты соцсетей, зависит от используемых тем, плагинов и контента, а также от того, загружаются ли собственные библиотеки e107 из сети доставки контента (CDN), что задается в разделе Админпанель -> Параметры -> Библиотеки скриптов. Запросы, которые плагин или тема отправляет самостоятельно, контролирует этот плагин или тема.

### lan_privacy.php · LAN_PRIVACY_UPDATE_CHECK_LABEL · new file
EN: Core update check  
RU: Проверка обновлений ядра

### lan_privacy.php · LAN_PRIVACY_UPDATE_CHECK_PURPOSE · new file
EN: Finds out whether a newer release of e107 is out.  
RU: Выясняет, вышла ли новая версия e107.

### lan_privacy.php · LAN_PRIVACY_UPDATE_CHECK_SENDS · new file
EN: Nothing, or the update channel when that is Development Preview.  
RU: Ничего, или канал обновлений, если это Development Preview.

### lan_privacy.php · LAN_PRIVACY_UPDATE_CHECK_TRIGGER · new file
EN: An administrator choosing Test Now on this page, or saving a privacy tier that allows contact in place of another tier. A scheduled task, if an administrator has set one up to check e107.org for core updates. Automatic: any admin page, once the saved result is out of date.  
RU: Администратор нажимает «Проверить сейчас» на этой странице или сохраняет уровень конфиденциальности, разрешающий обращения, вместо другого уровня. Запланированная задача, если администратор настроил ее для проверки обновлений ядра на e107.org. Автоматически: любая страница админпанели, когда сохраненный результат устарел.

### lan_privacy.php · LAN_PRIVACY_UPDATE_CHECK_SWITCH_LABEL · new file
EN: Core update check  
RU: Проверка обновлений ядра

### lan_privacy.php · LAN_PRIVACY_UPDATE_CHECK_SWITCH_PURPOSE · new file
EN: Tells administrators when a newer release of e107 is out.  
RU: Сообщает администраторам о выходе новой версии e107.

### lan_privacy.php · LAN_PRIVACY_NEWS_FEED_LABEL · new file
EN: e107 news feed  
RU: Лента новостей e107

### lan_privacy.php · LAN_PRIVACY_NEWS_FEED_PURPOSE · new file
EN: Supplies the e107 news for the dashboard.  
RU: Предоставляет новости e107 для панели управления.

### lan_privacy.php · LAN_PRIVACY_NEWS_FEED_SENDS · new file
EN: Nothing.  
RU: Ничего.

### lan_privacy.php · LAN_PRIVACY_NEWS_FEED_TRIGGER · new file
EN: Automatic: the dashboard, once its saved copy of the e107 news is out of date.  
RU: Автоматически: панель управления, когда ее сохраненная копия новостей e107 устарела.

### lan_privacy.php · LAN_PRIVACY_NEWS_FEED_SWITCH_LABEL · new file
EN: e107 news on the dashboard  
RU: Новости e107 на панели управления

### lan_privacy.php · LAN_PRIVACY_NEWS_FEED_SWITCH_PURPOSE · new file
EN: Shows the latest news from e107.org on the dashboard.  
RU: Показывает последние новости с e107.org на панели управления.

### lan_privacy.php · LAN_PRIVACY_PLUGIN_FEED_LABEL · new file
EN: Plugin news feed  
RU: Лента новостей плагинов

### lan_privacy.php · LAN_PRIVACY_PLUGIN_FEED_PURPOSE · new file
EN: Supplies the plugin news for the dashboard.  
RU: Предоставляет новости плагинов для панели управления.

### lan_privacy.php · LAN_PRIVACY_PLUGIN_FEED_SENDS · new file
EN: That it wants plugin news, and how many items.  
RU: То, что запрашиваются новости плагинов, и количество элементов.

### lan_privacy.php · LAN_PRIVACY_PLUGIN_FEED_TRIGGER · new file
EN: Automatic: the dashboard, once its saved copy of the plugin news is out of date.  
RU: Автоматически: панель управления, когда ее сохраненная копия новостей плагинов устарела.

### lan_privacy.php · LAN_PRIVACY_PLUGIN_FEED_SWITCH_LABEL · new file
EN: Plugin news on the dashboard  
RU: Новости плагинов на панели управления

### lan_privacy.php · LAN_PRIVACY_PLUGIN_FEED_SWITCH_PURPOSE · new file
EN: Shows plugin news from e107.org on the dashboard.  
RU: Показывает новости плагинов с e107.org на панели управления.

### lan_privacy.php · LAN_PRIVACY_THEME_FEED_LABEL · new file
EN: Theme news feed  
RU: Лента новостей тем

### lan_privacy.php · LAN_PRIVACY_THEME_FEED_PURPOSE · new file
EN: Supplies the theme news for the dashboard.  
RU: Предоставляет новости тем для панели управления.

### lan_privacy.php · LAN_PRIVACY_THEME_FEED_SENDS · new file
EN: That it wants theme news, and how many items.  
RU: То, что запрашиваются новости тем, и количество элементов.

### lan_privacy.php · LAN_PRIVACY_THEME_FEED_TRIGGER · new file
EN: Automatic: the dashboard, once its saved copy of the theme news is out of date.  
RU: Автоматически: панель управления, когда ее сохраненная копия новостей тем устарела.

### lan_privacy.php · LAN_PRIVACY_THEME_FEED_SWITCH_LABEL · new file
EN: Theme news on the dashboard  
RU: Новости тем на панели управления

### lan_privacy.php · LAN_PRIVACY_THEME_FEED_SWITCH_PURPOSE · new file
EN: Shows theme news from e107.org on the dashboard.  
RU: Показывает новости тем с e107.org на панели управления.

### lan_privacy.php · LAN_PRIVACY_ADDON_CATALOGUE_LABEL · new file
EN: Plugin and theme catalogue  
RU: Каталог плагинов и тем

### lan_privacy.php · LAN_PRIVACY_ADDON_CATALOGUE_PURPOSE · new file
EN: Lists the plugins and themes e107.org offers, for Find Plugins and Find Themes, and tells the dashboard which installed ones have a newer version there.  
RU: Показывает плагины и темы, которые предлагает e107.org, для страниц «Найти плагины» и «Найти темы», а также сообщает панели управления, для каких установленных есть новая версия.

### lan_privacy.php · LAN_PRIVACY_ADDON_CATALOGUE_SENDS · new file
EN: Whether it wants plugins or themes, how many results and from which point in the list, and the search words and category an administrator chose. It can also carry an e107.org account key, which only a plugin or custom code can set: e107 itself never does.  
RU: Запрашиваются ли плагины или темы, сколько результатов и с какого места списка, а также выбранные администратором слова поиска и категория. Также может передаваться ключ учетной записи e107.org, который может задать только плагин или пользовательский код: сама e107 этого никогда не делает.

### lan_privacy.php · LAN_PRIVACY_ADDON_CATALOGUE_TRIGGER · new file
EN: An administrator opening or searching Find Plugins or Find Themes. Automatic: the add-on update check on a main administrator's dashboard, once its saved result is out of date.  
RU: Администратор открывает или выполняет поиск на страницах «Найти плагины» или «Найти темы». Автоматически: проверка обновлений дополнений на панели управления главного администратора, когда сохраненный результат устарел.

### lan_privacy.php · LAN_PRIVACY_ADDON_CATALOGUE_SWITCH_LABEL · new file
EN: Add-on update check  
RU: Проверка обновлений дополнений

### lan_privacy.php · LAN_PRIVACY_ADDON_CATALOGUE_SWITCH_PURPOSE · new file
EN: Tells main administrators on the dashboard when e107.org has a newer version of an installed plugin or theme.  
RU: Сообщает главным администраторам на панели управления, когда на e107.org есть новая версия установленного плагина или темы.

### lan_privacy.php · LAN_PRIVACY_ADDON_DOWNLOAD_LABEL · new file
EN: Plugin or theme download  
RU: Загрузка плагина или темы

### lan_privacy.php · LAN_PRIVACY_ADDON_DOWNLOAD_PURPOSE · new file
EN: Fetches a plugin or theme an administrator chose to install.  
RU: Загружает плагин или тему, которые администратор решил установить.

### lan_privacy.php · LAN_PRIVACY_ADDON_DOWNLOAD_SENDS · new file
EN: The add-on's number and download details as the catalogue gave them, and whether it is a plugin or a theme. It can also carry an e107.org account key, which only a plugin or custom code can set, and any cookie e107 has saved for the host.  
RU: Номер дополнения и данные для загрузки, полученные из каталога, а также является ли оно плагином или темой. Также может передаваться ключ учетной записи e107.org, который может задать только плагин или пользовательский код, и любой cookie, сохраненный e107 для этого хоста.

### lan_privacy.php · LAN_PRIVACY_ADDON_DOWNLOAD_TRIGGER · new file
EN: An administrator downloading a plugin or theme from Find Plugins, Find Themes or an add-on update notice.  
RU: Администратор загружает плагин или тему со страниц «Найти плагины», «Найти темы» или из уведомления об обновлении дополнения.

### lan_privacy.php · LAN_PRIVACY_LANGUAGE_PACK_LIST_LABEL · new file
EN: Language pack list  
RU: Список языковых пакетов

### lan_privacy.php · LAN_PRIVACY_LANGUAGE_PACK_LIST_PURPOSE · new file
EN: Lists the language packs made for this version of e107.  
RU: Показывает языковые пакеты, созданные для этой версии e107.

### lan_privacy.php · LAN_PRIVACY_LANGUAGE_PACK_LIST_SENDS · new file
EN: The version number of this e107.  
RU: Номер версии этой e107.

### lan_privacy.php · LAN_PRIVACY_LANGUAGE_PACK_LIST_TRIGGER · new file
EN: An administrator opening the Language-Packs page under Language, or downloading a pack from it.  
RU: Администратор открывает страницу «Локализации сайта» в разделе «Язык» или загружает с нее пакет.

### lan_privacy.php · LAN_PRIVACY_LANGUAGE_PACK_DOWNLOAD_LABEL · new file
EN: Language pack download  
RU: Загрузка языкового пакета

### lan_privacy.php · LAN_PRIVACY_LANGUAGE_PACK_DOWNLOAD_PURPOSE · new file
EN: Fetches a language pack an administrator chose, from the address the language pack list gives for it.  
RU: Загружает выбранный администратором языковой пакет с адреса, указанного для него в списке языковых пакетов.

### lan_privacy.php · LAN_PRIVACY_LANGUAGE_PACK_DOWNLOAD_SENDS · new file
EN: Nothing but the pack's address from the list, and any cookie e107 has saved for the host.  
RU: Ничего, кроме адреса пакета из списка и любого cookie, сохраненного e107 для этого хоста.

### lan_privacy.php · LAN_PRIVACY_LANGUAGE_PACK_DOWNLOAD_TRIGGER · new file
EN: An administrator downloading a pack on the Language-Packs page under Language.  
RU: Администратор загружает пакет на странице «Локализации сайта» в разделе «Язык».

### lan_privacy.php · LAN_PRIVACY_GITHUB_SYNC_LABEL · new file
EN: Sync with GitHub  
RU: Синхронизировать с GitHub

### lan_privacy.php · LAN_PRIVACY_GITHUB_SYNC_PURPOSE · new file
EN: Fetches the e107 project's latest development code, to overwrite this site's files with it.  
RU: Загружает последний код разработки проекта e107, чтобы перезаписать им файлы этого сайта.

### lan_privacy.php · LAN_PRIVACY_GITHUB_SYNC_SENDS · new file
EN: Nothing but any cookie e107 has saved for the host.  
RU: Ничего, кроме любого cookie, сохраненного e107 для этого хоста.

### lan_privacy.php · LAN_PRIVACY_GITHUB_SYNC_TRIGGER · new file
EN: An administrator overwriting this site's files from Sync with Github in Database, which developer mode offers.  
RU: Администратор перезаписывает файлы этого сайта через «Синхронизировать с Github» в разделе «База данных», доступном в режиме разработчика.


## e107_languages/Russian/admin/lan_theme.php

### lan_theme.php · TPVLAN_REFUSED_NOT_AN_ADMIN_THEME · added
EN: The admin theme was not changed, because that theme can't be one. An admin theme needs an admin stylesheet in its theme.xml or an admin_theme.php, and a folder name made only of letters, digits, _ and -.  
RU: Тема админпанели не изменена, так как эта тема не может ею быть. Теме админпанели нужна таблица стилей для админпанели в theme.xml или файл admin_theme.php, а имя папки должно состоять только из букв, цифр, _ и -.


## e107_languages/Russian/admin/lan_upload.php

### lan_upload.php · UPLLAN_48 · added
EN: For security reasons allowed file types has been moved out of the database into a\nflatfile located in your admin directory. To use, rename the file e107_admin/filetypes_.php to e107_admin/filetypes.php \n\nand add a comma delimited list of file type extensions to it. You should not allow the upload of .html, .txt, etc., as an attacker may upload a file of this type which includes malicious javascript. You should also, of course, not allow \n\nthe upload of .php files or any other type of executable script.  
RU: По соображениям безопасности список разрешенных типов файлов перенесен из базы данных в\nфайл в каталоге администратора. Чтобы использовать его, переименуйте файл e107_admin/filetypes_.php в e107_admin/filetypes.php \n\nи добавьте в него список расширений файлов через запятую. Не следует разрешать загрузку .html, .txt и т.п., так как злоумышленник может загрузить файл такого типа с вредоносным JavaScript. И, конечно, не следует разрешать \n\nзагрузку файлов .php или любых других исполняемых скриптов.


## e107_languages/Russian/admin/lan_users.php

### lan_users.php · USRLAN_EMU_1 · added
EN: Emulate permissions of [x] (admin area)  
RU: Эмулировать права [x] (админпанель)


## e107_languages/Russian/lan_fpw.php

### lan_fpw.php · LAN_FPW_ADMIN_ATTEMPT · added
EN: Password reset attempted for the main administrator account  
RU: Попытка сброса пароля учетной записи главного администратора

### lan_fpw.php · LAN_FPW_ADMIN_ATTEMPT_SUMMARY · added
EN: [x] attempt(s) to reset the main administrator's password have been turned away since [y], the last at [z].  
RU: С [y] отклонено попыток сбросить пароль главного администратора: [x], последняя — [z].

### lan_fpw.php · LAN_FPW_ADMIN_ATTEMPT_LAST_FROM · added
EN: The last one came from [x].  
RU: Последняя пришла с [x].


## e107_languages/Russian/lan_installer.php

### lan_installer.php · LANINS_PRIVACY_DISCLOSURE · added
EN: Once it is installed, e107 can contact e107.org and the e107 project's download sites for such things as update checks, news in the admin area and the plugin and theme catalogue; this installer contacts neither. Each request lets the server see the IP address this site connects from, as any request does, and none sends this site's name or web address. The tier chosen here can be changed later in Admin -> Settings -> Privacy.  
RU: После установки e107 может обращаться к e107.org и к сайтам загрузок проекта e107, например для проверки обновлений, новостей в админпанели и каталога плагинов и тем; этот установщик не обращается ни к одному из них. Каждый запрос позволяет серверу увидеть IP-адрес, с которого подключается этот сайт, как и любой запрос, и ни один не передает название или веб-адрес этого сайта. Выбранный здесь уровень можно позже изменить в разделе Админпанель -> Настройки -> Конфиденциальность.

### lan_installer.php · LANINS_PRIVACY_TIER_FUNCTIONAL_HELP · added
EN: e107 contacts e107.org and the e107 project's download sites when an administrator asks for something that needs them, and automatically for such things as update checks and news in the admin area. Each of those can be switched off on its own once the site is installed; Admin -> Settings -> Privacy shows where.  
RU: e107 обращается к e107.org и к сайтам загрузок проекта e107, когда администратор запрашивает что-то, что их требует, а также автоматически, например для проверки обновлений и новостей в админпанели. Каждую из этих функций можно отключить отдельно после установки сайта; где именно — показывает раздел Админпанель -> Настройки -> Конфиденциальность.

### lan_installer.php · LANINS_PRIVACY_TIER_DARK_HELP · added
EN: e107 never contacts e107.org or the e107 project's download sites, whatever an administrator asks for. Whatever needs them does not work, such as update checks and finding plugins, themes and language packs.  
RU: e107 никогда не обращается к e107.org и к сайтам загрузок проекта e107, что бы ни запрашивал администратор. Все, что их требует, не работает, например проверка обновлений и поиск плагинов, тем и языковых пакетов.


## e107_languages/Russian/lan_page.php

### lan_page.php · LAN_PAGE_18 · added
EN: Log in to view this page  
RU: Войдите, чтобы просмотреть эту страницу


## e107_languages/Russian/lan_print.php

### lan_print.php · LAN_PRINT_PAGE_NAME · added
EN: Printer Friendly  
RU: Версия для печати


## e107_languages/Russian/lan_signup.php

### lan_signup.php · LAN_108 · added
EN: Registration complete  
RU: Регистрация завершена

### lan_signup.php · LAN_185 · added
EN: You left required field(s) blank  
RU: Вы не заполнили обязательные поля


## e107_languages/Russian/lan_submitnews.php

### lan_submitnews.php · SUBNEWSLAN_ATTACH_MIN_DIMENSIONS · added
EN: Minimum dimensions: [x]px × [y]px  
RU: Минимальные размеры: [x]px × [y]px

### lan_submitnews.php · SUBNEWSLAN_ATTACH_TOO_SMALL · added
EN: One of your images has dimensions smaller than [x]px × [y]px. Please correct the attachment and submit the form again.  
RU: Одно из Ваших изображений меньше [x]px × [y]px. Исправьте вложение и отправьте форму снова.


## e107_plugins/download/languages/Russian/Russian_admin.php

### Russian_admin.php · LAN_DL_SECURITY_NGINX_SECURELINKMD5_EXPRESSION · placeholder fix
EN: [NGINX secure_link_md5 expression]  
RU: [NGINX secure_link_md5 выражение]


## e107_plugins/download/languages/Russian/Russian_front.php

### Russian_front.php · LAN_dl_80 · added
EN: Back to [x]  
RU: Назад к [x]


## e107_plugins/download/languages/Russian/Russian_log.php

### Russian_log.php · LAN_AL_DOWNL_12 · added
EN: Download mirror added  
RU: Зеркало загрузки добавлено

### Russian_log.php · LAN_AL_DOWNL_13 · added
EN: Download mirror updated  
RU: Зеркало загрузки обновлено

### Russian_log.php · LAN_AL_DOWNL_14 · added
EN: Download mirror deleted  
RU: Зеркало загрузки удалено

### Russian_log.php · LAN_AL_DOWNL_15 · added
EN:   
RU: 


## e107_plugins/faqs/languages/Russian/Russian_admin.php

### Russian_admin.php · LANA_FAQ_PREF_24 · added
EN: Ask a Question: character min length  
RU: Задать вопрос: минимальная длина в символах


## e107_plugins/featurebox/languages/Russian_admin_featurebox.php

### Russian_admin_featurebox.php · LAN_FEATUREBOX_SEF · added
EN: Shortcode name  
RU: Имя шорткода

### Russian_admin_featurebox.php · LAN_FEATUREBOX_SEF_HELP · added
EN: How a layout addresses this category, as {FEATUREBOX|my-category}. Letters, numbers, - and _ only; anything else is converted.  
RU: Как макет обращается к этой категории, например {FEATUREBOX|my-category}. Только буквы, цифры, - и _; все остальное преобразуется.

### Russian_admin_featurebox.php · LAN_FEATUREBOX_SEF_EMPTY · added
EN: Please give this category a shortcode name containing letters, numbers, - or _.  
RU: Укажите для этой категории имя шорткода, содержащее буквы, цифры, - или _.

### Russian_admin_featurebox.php · LAN_FEATUREBOX_SEF_TAKEN · added
EN: Another category already uses that shortcode name. Please choose a different one.  
RU: Это имя шорткода уже используется другой категорией. Выберите другое.

### Russian_admin_featurebox.php · LAN_FEATUREBOX_LAYOUT_RESERVED · added
EN: The Unassigned layout belongs to the system category. Please choose a different layout.  
RU: Макет «Не назначено» принадлежит системной категории. Выберите другой макет.

### Russian_admin_featurebox.php · LAN_FEATUREBOX_CUSTOM_FIELDS · added
EN: Custom Fields  
RU: Настраиваемые поля


## e107_plugins/gallery/languages/Russian/Russian_admin.php

### Russian_admin.php · LAN_GALLERY_ADMIN_72 · added
EN: Order categories by  
RU: Сортировка категорий

### Russian_admin.php · LAN_GALLERY_ADMIN_73 · added
EN: Category ID ASC  
RU: ID категории ASC

### Russian_admin.php · LAN_GALLERY_ADMIN_74 · added
EN: Category ID DESC  
RU: ID категории DESC

### Russian_admin.php · LAN_GALLERY_ADMIN_75 · added
EN: Category Name ASC  
RU: Название категории ASC

### Russian_admin.php · LAN_GALLERY_ADMIN_76 · added
EN: Category Name DESC  
RU: Название категории DESC

### Russian_admin.php · LAN_GALLERY_ADMIN_77 · added
EN: Category Order ASC  
RU: Порядок категорий ASC

### Russian_admin.php · LAN_GALLERY_ADMIN_78 · added
EN: Category Order DESC  
RU: Порядок категорий DESC


## e107_plugins/linkwords/languages/Russian_admin.php

### Russian_admin.php · LAN_LW_HELP_01 · placeholder fix
EN: \<b>Areas to enable\</b>\<br />\n\n  many areas of text have an associated "context", and linkwords will only be displayed in areas matching that context.\<br />\<br />\n\n  \<b>Linkwords Disable\</b>\<br />\n\n  Linkwords may be disabled on specific pages, or pages matching a pattern. Enter these here (same syntax as for menus), one pattern per line. \n\n  If the pattern ends in "!", this corresponds to "end of query", and is usually an exact match. Otherwise any URL containing the specified string will match.\<br />\n\n  Note that linkwords are \<i>never\</i> displayed on admin pages.\<br />\<br />\n\n  \<b>Enable Ajax Functionality\</b>\<br />\n\n  The tooltips can use Ajax to get information for display. This usually requires some custom coding.\<br />\<br />\n\n  \<b>Suppress link on current page\</b>\<br />\n\n  Usually its pointless for the user to be able to click a link if they"re already on the page. Tick this box to remove the option,\<br />  
RU: \<b>Области применения\</b>\<br />\n\n  многие области текста имеют связанный «контекст», и линкворды будут отображаться только в областях, соответствующих этому контексту.\<br />\<br />\n\n  \<b>Отключение линквордов\</b>\<br />\n\n  Линкворды можно отключить на определенных страницах или на страницах, соответствующих шаблону. Укажите их здесь (тот же синтаксис, что и для меню), по одному шаблону в строке. \n\n  Если шаблон заканчивается на «!», это означает «конец запроса» и обычно соответствует точному совпадению. В противном случае совпадет любой URL, содержащий указанную строку.\<br />\n\n  Обратите внимание, что линкворды \<i>никогда\</i> не отображаются на страницах админпанели.\<br />\<br />\n\n  \<b>Включить функции Ajax\</b>\<br />\n\n  Подсказки могут использовать Ajax для получения отображаемой информации. Обычно для этого требуется дополнительное программирование.\<br />\<br />\n\n  \<b>Не показывать ссылку на текущей странице\</b>\<br />\n\n  Обычно нет смысла давать пользователю возможность нажать на ссылку, если он уже находится на этой странице. Отметьте этот флажок, чтобы убрать такую возможность,\<br />


## e107_plugins/newsfeed/languages/Russian_admin.php

### Russian_admin.php · NFLAN_42 · placeholder fix
EN: [h=4]Newsfeed Title[/h]\n\tEnter a name to identify the newsfeed accurately.\n\n\t[h=4]URL to RSS Feed[/h]\n\n\tThe RSS provider will give you a web address (URL) for the newsfeed.\n\n\t[h=4]Path to Image[/h]\n\n\tIf the provider specifies an image to use, enter 'default' to use it or choose use your own image by entering the image address. Leave blank to use no image at all.\n\n\t[h=4]Description[/h]\n\n\tEnter a short description for the feed, or 'default' to use the description defined in the feed (if there is one).\n\n\t[h=4]Update Interval[/h]\n\n\tEnter the number of seconds before the feed is updated. \n\n\tFor example, 1800 = 30 Minutes, 3600 = 1 Hour, 86400 = 1 Day.\n\n\t[h=4]Activation[/h]\n\n\tNewsfeeds can be displayed in the menu only or on the newsfeed page. Enter the details where feeds should be displayed. To see newsfeeds in e107 menus you will need to activate the [b]Newsfeeds Menu[/b] in [link=".e_ADMIN."menus.php]Menu Manager[/link].  
RU: [h=4]Канала имя:[/h]\n\tИдентифицирующее имя канала может быть все, что вам нравится.[h=4]URL-адрес rss-канала:[/h]\n\tАдрес rss-канал\n\t[h=4]Путь к изображению:[/h]\n\tЕсли канал имеет определенные в нем изображение, введите «по умолчанию», чтобы использовать его. Чтобы использовать собственное изображение, введите полный путь к нему. Оставьте пустым, чтобы использовать изображение не на всех.\n\t[h=4]Описание:[/h]\n\tВведите краткое описание веб-канала, или «по умолчанию», чтобы использовать описание определенных в корм (если имеется).\n\t[h=4]Интервал обновления в секундах:[/h]\n\tКоличество секунд, которые пройти, прежде чем обновления веб-канала, например, 1800: 30 минут, 3600: час.\n\t[h=4]Активации:[/h]\n\tГде вы хотите результатов каналов для отображения, чтобы увидеть меню каналов, вам будет нужно активировать в [b]меню ленты новостей[/b] на [link={e_ADMIN}menus.php]странице меню[/link].


## e107_plugins/pm/languages/Russian_global.php

### Russian_global.php · LAN_PLUGIN_PM_NAV · added
EN: Private messages  
RU: Личные сообщения

### Russian_global.php · LAN_PLUGIN_PM_UNREAD · added
EN: unread  
RU: не прочитано


## e107_plugins/rss_menu/languages/Russian_admin_rss_menu.php

### Russian_admin_rss_menu.php · RSS_LAN_ADMIN_34 · added
EN: Enable separate feeds for each news category?  
RU: Включить отдельные ленты для каждой категории новостей?

