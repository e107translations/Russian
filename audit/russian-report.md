# Russian language pack — master (e107 2.4)

Date and time (UTC): 2026-12-10 13:14

## SHAs

| Item | SHA |
|---|---|
| master before | `d2237584b6f825bd41a4827a75f974df5b932cc4` |
| master pack head (before audit commit) | `048077973aa37f7f5979597ee660041bc4e22801` |
| e107inc/e107 master | `8e098c9c378225c8e0d1685e8f28fe4a89684258` |
| e107translations/Slovak master | `5e7cb92f3fbb343352d6b9801b5e9e4587ab4c55` |
| e107sk/Czech master | `2d786957d1a1b52c4476fb3fdf0b67ad909580ed` |
| e107translations/Russian v2.3.14 | `96d6944d80755bcdc2620f4eba49580c45801bd0` |

## Totals

- Files converted to the array format: 163
- Files added: 2 (95 keys)
- Keys added to existing files: 114
- Placeholder fixes: 3
- Obsolete files deleted: 21 (18 define-format, 3 admin help)
- Obsolete keys kept: 114 in 24 files

## Format

- Upstream English `master` and Slovak `master`: `<?php`, comment header, `return [` with `    'KEY' => "value",` (single-quoted keys, double-quoted values, 4-space indent), `];`.
- Russian files follow that format. The existing Russian file header is kept; `setlocale()` in `Russian.php` stays above `return [`, as in English and Slovak.

## Path mapping

Rule: replace `English` with `Russian` in directory and file name. Scope: `e107_languages/English/`, `e107_plugins/*/languages/`, `e107_themes/*/languages/`. Left out: `e107_tests/` (test data).

| English (master) | Russian | Status |
|---|---|---|
| `e107_languages/English/English.php` | `e107_languages/Russian/Russian.php` | exists |
| `e107_languages/English/admin/help/admin_log.php` | `e107_languages/Russian/admin/help/admin_log.php` | exists |
| `e107_languages/English/admin/help/administrator.php` | `e107_languages/Russian/admin/help/administrator.php` | exists |
| `e107_languages/English/admin/help/banlist.php` | `e107_languages/Russian/admin/help/banlist.php` | exists |
| `e107_languages/English/admin/help/cache.php` | `e107_languages/Russian/admin/help/cache.php` | exists |
| `e107_languages/English/admin/help/cpage.php` | `e107_languages/Russian/admin/help/cpage.php` | exists |
| `e107_languages/English/admin/help/db.php` | `e107_languages/Russian/admin/help/db.php` | exists |
| `e107_languages/English/admin/help/download.php` | `e107_languages/Russian/admin/help/download.php` | exists |
| `e107_languages/English/admin/help/emoticon.php` | `e107_languages/Russian/admin/help/emoticon.php` | exists |
| `e107_languages/English/admin/help/fileinspector.php` | `e107_languages/Russian/admin/help/fileinspector.php` | exists |
| `e107_languages/English/admin/help/filemanager.php` | `e107_languages/Russian/admin/help/filemanager.php` | exists |
| `e107_languages/English/admin/help/frontpage.php` | `e107_languages/Russian/admin/help/frontpage.php` | exists |
| `e107_languages/English/admin/help/image.php` | `e107_languages/Russian/admin/help/image.php` | exists |
| `e107_languages/English/admin/help/language.php` | `e107_languages/Russian/admin/help/language.php` | exists |
| `e107_languages/English/admin/help/links.php` | `e107_languages/Russian/admin/help/links.php` | exists |
| `e107_languages/English/admin/help/mailout.php` | `e107_languages/Russian/admin/help/mailout.php` | exists |
| `e107_languages/English/admin/help/menus.php` | `e107_languages/Russian/admin/help/menus.php` | exists |
| `e107_languages/English/admin/help/newspost.php` | `e107_languages/Russian/admin/help/newspost.php` | exists |
| `e107_languages/English/admin/help/notify.php` | `e107_languages/Russian/admin/help/notify.php` | exists |
| `e107_languages/English/admin/help/phpinfo.php` | `e107_languages/Russian/admin/help/phpinfo.php` | exists |
| `e107_languages/English/admin/help/prefs.php` | `e107_languages/Russian/admin/help/prefs.php` | exists |
| `e107_languages/English/admin/help/search.php` | `e107_languages/Russian/admin/help/search.php` | exists |
| `e107_languages/English/admin/help/ugflag.php` | `e107_languages/Russian/admin/help/ugflag.php` | exists |
| `e107_languages/English/admin/help/updateadmin.php` | `e107_languages/Russian/admin/help/updateadmin.php` | exists |
| `e107_languages/English/admin/help/upload.php` | `e107_languages/Russian/admin/help/upload.php` | exists |
| `e107_languages/English/admin/help/userclass2.php` | `e107_languages/Russian/admin/help/userclass2.php` | exists |
| `e107_languages/English/admin/help/users.php` | `e107_languages/Russian/admin/help/users.php` | exists |
| `e107_languages/English/admin/help/users_extended.php` | `e107_languages/Russian/admin/help/users_extended.php` | exists |
| `e107_languages/English/admin/help/wmessage.php` | `e107_languages/Russian/admin/help/wmessage.php` | exists |
| `e107_languages/English/admin/lan_admin.php` | `e107_languages/Russian/admin/lan_admin.php` | exists |
| `e107_languages/English/admin/lan_admin_log.php` | `e107_languages/Russian/admin/lan_admin_log.php` | exists |
| `e107_languages/English/admin/lan_administrator.php` | `e107_languages/Russian/admin/lan_administrator.php` | exists |
| `e107_languages/English/admin/lan_banlist.php` | `e107_languages/Russian/admin/lan_banlist.php` | exists |
| `e107_languages/English/admin/lan_cache.php` | `e107_languages/Russian/admin/lan_cache.php` | exists |
| `e107_languages/English/admin/lan_cpage.php` | `e107_languages/Russian/admin/lan_cpage.php` | exists |
| `e107_languages/English/admin/lan_credits.php` | `e107_languages/Russian/admin/lan_credits.php` | exists |
| `e107_languages/English/admin/lan_cron.php` | `e107_languages/Russian/admin/lan_cron.php` | exists |
| `e107_languages/English/admin/lan_db.php` | `e107_languages/Russian/admin/lan_db.php` | exists |
| `e107_languages/English/admin/lan_db_verify.php` | `e107_languages/Russian/admin/lan_db_verify.php` | exists |
| `e107_languages/English/admin/lan_docs.php` | `e107_languages/Russian/admin/lan_docs.php` | exists |
| `e107_languages/English/admin/lan_e107_update.php` | `e107_languages/Russian/admin/lan_e107_update.php` | exists |
| `e107_languages/English/admin/lan_emoticon.php` | `e107_languages/Russian/admin/lan_emoticon.php` | exists |
| `e107_languages/English/admin/lan_eurl.php` | `e107_languages/Russian/admin/lan_eurl.php` | exists |
| `e107_languages/English/admin/lan_fileinspector.php` | `e107_languages/Russian/admin/lan_fileinspector.php` | exists |
| `e107_languages/English/admin/lan_filemanager.php` | `e107_languages/Russian/admin/lan_filemanager.php` | exists |
| `e107_languages/English/admin/lan_fla.php` | `e107_languages/Russian/admin/lan_fla.php` | exists |
| `e107_languages/English/admin/lan_footer.php` | `e107_languages/Russian/admin/lan_footer.php` | exists |
| `e107_languages/English/admin/lan_frontpage.php` | `e107_languages/Russian/admin/lan_frontpage.php` | exists |
| `e107_languages/English/admin/lan_header.php` | `e107_languages/Russian/admin/lan_header.php` | exists |
| `e107_languages/English/admin/lan_history.php` | `e107_languages/Russian/admin/lan_history.php` | added |
| `e107_languages/English/admin/lan_image.php` | `e107_languages/Russian/admin/lan_image.php` | exists |
| `e107_languages/English/admin/lan_lancheck.php` | `e107_languages/Russian/admin/lan_lancheck.php` | exists |
| `e107_languages/English/admin/lan_language.php` | `e107_languages/Russian/admin/lan_language.php` | exists |
| `e107_languages/English/admin/lan_links.php` | `e107_languages/Russian/admin/lan_links.php` | exists |
| `e107_languages/English/admin/lan_log_messages.php` | `e107_languages/Russian/admin/lan_log_messages.php` | exists |
| `e107_languages/English/admin/lan_mailout.php` | `e107_languages/Russian/admin/lan_mailout.php` | exists |
| `e107_languages/English/admin/lan_menus.php` | `e107_languages/Russian/admin/lan_menus.php` | exists |
| `e107_languages/English/admin/lan_message.php` | `e107_languages/Russian/admin/lan_message.php` | exists |
| `e107_languages/English/admin/lan_meta.php` | `e107_languages/Russian/admin/lan_meta.php` | exists |
| `e107_languages/English/admin/lan_newspost.php` | `e107_languages/Russian/admin/lan_newspost.php` | exists |
| `e107_languages/English/admin/lan_notify.php` | `e107_languages/Russian/admin/lan_notify.php` | exists |
| `e107_languages/English/admin/lan_phpinfo.php` | `e107_languages/Russian/admin/lan_phpinfo.php` | exists |
| `e107_languages/English/admin/lan_plugin.php` | `e107_languages/Russian/admin/lan_plugin.php` | exists |
| `e107_languages/English/admin/lan_prefs.php` | `e107_languages/Russian/admin/lan_prefs.php` | exists |
| `e107_languages/English/admin/lan_privacy.php` | `e107_languages/Russian/admin/lan_privacy.php` | added |
| `e107_languages/English/admin/lan_search.php` | `e107_languages/Russian/admin/lan_search.php` | exists |
| `e107_languages/English/admin/lan_theme.php` | `e107_languages/Russian/admin/lan_theme.php` | exists |
| `e107_languages/English/admin/lan_ugflag.php` | `e107_languages/Russian/admin/lan_ugflag.php` | exists |
| `e107_languages/English/admin/lan_updateadmin.php` | `e107_languages/Russian/admin/lan_updateadmin.php` | exists |
| `e107_languages/English/admin/lan_upload.php` | `e107_languages/Russian/admin/lan_upload.php` | exists |
| `e107_languages/English/admin/lan_userclass2.php` | `e107_languages/Russian/admin/lan_userclass2.php` | exists |
| `e107_languages/English/admin/lan_users.php` | `e107_languages/Russian/admin/lan_users.php` | exists |
| `e107_languages/English/admin/lan_users_extended.php` | `e107_languages/Russian/admin/lan_users_extended.php` | exists |
| `e107_languages/English/admin/lan_validator.php` | `e107_languages/Russian/admin/lan_validator.php` | exists |
| `e107_languages/English/admin/lan_wmessage.php` | `e107_languages/Russian/admin/lan_wmessage.php` | exists |
| `e107_languages/English/lan_comment.php` | `e107_languages/Russian/lan_comment.php` | exists |
| `e107_languages/English/lan_contact.php` | `e107_languages/Russian/lan_contact.php` | exists |
| `e107_languages/English/lan_date.php` | `e107_languages/Russian/lan_date.php` | exists |
| `e107_languages/English/lan_email.php` | `e107_languages/Russian/lan_email.php` | exists |
| `e107_languages/English/lan_error.php` | `e107_languages/Russian/lan_error.php` | exists |
| `e107_languages/English/lan_form_handler.php` | `e107_languages/Russian/lan_form_handler.php` | exists |
| `e107_languages/English/lan_fpw.php` | `e107_languages/Russian/lan_fpw.php` | exists |
| `e107_languages/English/lan_installer.php` | `e107_languages/Russian/lan_installer.php` | exists |
| `e107_languages/English/lan_library_manager.php` | `e107_languages/Russian/lan_library_manager.php` | exists |
| `e107_languages/English/lan_login.php` | `e107_languages/Russian/lan_login.php` | exists |
| `e107_languages/English/lan_mail_handler.php` | `e107_languages/Russian/lan_mail_handler.php` | exists |
| `e107_languages/English/lan_membersonly.php` | `e107_languages/Russian/lan_membersonly.php` | exists |
| `e107_languages/English/lan_news.php` | `e107_languages/Russian/lan_news.php` | exists |
| `e107_languages/English/lan_notify.php` | `e107_languages/Russian/lan_notify.php` | exists |
| `e107_languages/English/lan_np.php` | `e107_languages/Russian/lan_np.php` | exists |
| `e107_languages/English/lan_online.php` | `e107_languages/Russian/lan_online.php` | exists |
| `e107_languages/English/lan_page.php` | `e107_languages/Russian/lan_page.php` | exists |
| `e107_languages/English/lan_print.php` | `e107_languages/Russian/lan_print.php` | exists |
| `e107_languages/English/lan_rate.php` | `e107_languages/Russian/lan_rate.php` | exists |
| `e107_languages/English/lan_ren_help.php` | `e107_languages/Russian/lan_ren_help.php` | exists |
| `e107_languages/English/lan_search.php` | `e107_languages/Russian/lan_search.php` | exists |
| `e107_languages/English/lan_signup.php` | `e107_languages/Russian/lan_signup.php` | exists |
| `e107_languages/English/lan_sitedown.php` | `e107_languages/Russian/lan_sitedown.php` | exists |
| `e107_languages/English/lan_sitelinks.php` | `e107_languages/Russian/lan_sitelinks.php` | exists |
| `e107_languages/English/lan_submitnews.php` | `e107_languages/Russian/lan_submitnews.php` | exists |
| `e107_languages/English/lan_top.php` | `e107_languages/Russian/lan_top.php` | exists |
| `e107_languages/English/lan_upload.php` | `e107_languages/Russian/lan_upload.php` | exists |
| `e107_languages/English/lan_upload_handler.php` | `e107_languages/Russian/lan_upload_handler.php` | exists |
| `e107_languages/English/lan_user.php` | `e107_languages/Russian/lan_user.php` | exists |
| `e107_languages/English/lan_user_extended.php` | `e107_languages/Russian/lan_user_extended.php` | exists |
| `e107_languages/English/lan_user_select.php` | `e107_languages/Russian/lan_user_select.php` | exists |
| `e107_languages/English/lan_userclass.php` | `e107_languages/Russian/lan_userclass.php` | exists |
| `e107_languages/English/lan_userposts.php` | `e107_languages/Russian/lan_userposts.php` | exists |
| `e107_languages/English/lan_usersettings.php` | `e107_languages/Russian/lan_usersettings.php` | exists |
| `e107_plugins/_blank/languages/English/English_global.php` | `e107_plugins/_blank/languages/Russian/Russian_global.php` | exists |
| `e107_plugins/alt_auth/languages/English/English_log.php` | `e107_plugins/alt_auth/languages/Russian/Russian_log.php` | exists |
| `e107_plugins/alt_auth/languages/English/admin_alt_auth.php` | `e107_plugins/alt_auth/languages/Russian/admin_alt_auth.php` | exists |
| `e107_plugins/alt_auth/languages/English/admin_e107db_conf.php` | `e107_plugins/alt_auth/languages/Russian/admin_e107db_conf.php` | exists |
| `e107_plugins/alt_auth/languages/English/admin_importdb_conf.php` | `e107_plugins/alt_auth/languages/Russian/admin_importdb_conf.php` | exists |
| `e107_plugins/alt_auth/languages/English/admin_ldap_conf.php` | `e107_plugins/alt_auth/languages/Russian/admin_ldap_conf.php` | exists |
| `e107_plugins/alt_auth/languages/English/admin_otherdb_conf.php` | `e107_plugins/alt_auth/languages/Russian/admin_otherdb_conf.php` | exists |
| `e107_plugins/alt_auth/languages/English/admin_radius_conf.php` | `e107_plugins/alt_auth/languages/Russian/admin_radius_conf.php` | exists |
| `e107_plugins/banner/languages/English_admin.php` | `e107_plugins/banner/languages/Russian_admin.php` | exists |
| `e107_plugins/banner/languages/English_front.php` | `e107_plugins/banner/languages/Russian_front.php` | exists |
| `e107_plugins/banner/languages/English_global.php` | `e107_plugins/banner/languages/Russian_global.php` | exists |
| `e107_plugins/banner/languages/English_menu_banner.php` | `e107_plugins/banner/languages/Russian_menu_banner.php` | exists |
| `e107_plugins/blogcalendar_menu/languages/English.php` | `e107_plugins/blogcalendar_menu/languages/Russian.php` | exists |
| `e107_plugins/chatbox_menu/languages/English/English.php` | `e107_plugins/chatbox_menu/languages/Russian/Russian.php` | exists |
| `e107_plugins/chatbox_menu/languages/English/English_global.php` | `e107_plugins/chatbox_menu/languages/Russian/Russian_global.php` | exists |
| `e107_plugins/chatbox_menu/languages/English/admin_chatbox_menu.php` | `e107_plugins/chatbox_menu/languages/Russian/admin_chatbox_menu.php` | exists |
| `e107_plugins/comment_menu/languages/English.php` | `e107_plugins/comment_menu/languages/Russian.php` | exists |
| `e107_plugins/download/languages/English/English_admin.php` | `e107_plugins/download/languages/Russian/Russian_admin.php` | exists |
| `e107_plugins/download/languages/English/English_front.php` | `e107_plugins/download/languages/Russian/Russian_front.php` | exists |
| `e107_plugins/download/languages/English/English_global.php` | `e107_plugins/download/languages/Russian/Russian_global.php` | exists |
| `e107_plugins/download/languages/English/English_log.php` | `e107_plugins/download/languages/Russian/Russian_log.php` | exists |
| `e107_plugins/faqs/languages/English/English_admin.php` | `e107_plugins/faqs/languages/Russian/Russian_admin.php` | exists |
| `e107_plugins/faqs/languages/English/English_front.php` | `e107_plugins/faqs/languages/Russian/Russian_front.php` | exists |
| `e107_plugins/faqs/languages/English/English_global.php` | `e107_plugins/faqs/languages/Russian/Russian_global.php` | exists |
| `e107_plugins/featurebox/languages/English_admin_featurebox.php` | `e107_plugins/featurebox/languages/Russian_admin_featurebox.php` | exists |
| `e107_plugins/featurebox/languages/English_front_featurebox.php` | `e107_plugins/featurebox/languages/Russian_front_featurebox.php` | exists |
| `e107_plugins/featurebox/languages/English_global.php` | `e107_plugins/featurebox/languages/Russian_global.php` | exists |
| `e107_plugins/forum/languages/English/English_admin.php` | `e107_plugins/forum/languages/Russian/Russian_admin.php` | exists |
| `e107_plugins/forum/languages/English/English_front.php` | `e107_plugins/forum/languages/Russian/Russian_front.php` | exists |
| `e107_plugins/forum/languages/English/English_global.php` | `e107_plugins/forum/languages/Russian/Russian_global.php` | exists |
| `e107_plugins/forum/languages/English/English_menu.php` | `e107_plugins/forum/languages/Russian/Russian_menu.php` | exists |
| `e107_plugins/forum/languages/English/English_notify.php` | `e107_plugins/forum/languages/Russian/Russian_notify.php` | exists |
| `e107_plugins/forum/languages/English/English_search.php` | `e107_plugins/forum/languages/Russian/Russian_search.php` | exists |
| `e107_plugins/gallery/languages/English/English_admin.php` | `e107_plugins/gallery/languages/Russian/Russian_admin.php` | exists |
| `e107_plugins/gallery/languages/English/English_front.php` | `e107_plugins/gallery/languages/Russian/Russian_front.php` | exists |
| `e107_plugins/gallery/languages/English/English_global.php` | `e107_plugins/gallery/languages/Russian/Russian_global.php` | exists |
| `e107_plugins/gsitemap/languages/English_admin.php` | `e107_plugins/gsitemap/languages/Russian_admin.php` | exists |
| `e107_plugins/gsitemap/languages/English_front.php` | `e107_plugins/gsitemap/languages/Russian_front.php` | exists |
| `e107_plugins/gsitemap/languages/English_global.php` | `e107_plugins/gsitemap/languages/Russian_global.php` | exists |
| `e107_plugins/gsitemap/languages/English_log.php` | `e107_plugins/gsitemap/languages/Russian_log.php` | exists |
| `e107_plugins/hero/languages/English/English_admin.php` | `e107_plugins/hero/languages/Russian/Russian_admin.php` | exists |
| `e107_plugins/hero/languages/English/English_global.php` | `e107_plugins/hero/languages/Russian/Russian_global.php` | exists |
| `e107_plugins/import/languages/English_admin.php` | `e107_plugins/import/languages/Russian_admin.php` | exists |
| `e107_plugins/import/languages/English_global.php` | `e107_plugins/import/languages/Russian_global.php` | exists |
| `e107_plugins/linkwords/languages/English_admin.php` | `e107_plugins/linkwords/languages/Russian_admin.php` | exists |
| `e107_plugins/linkwords/languages/English_global.php` | `e107_plugins/linkwords/languages/Russian_global.php` | exists |
| `e107_plugins/linkwords/languages/English_log.php` | `e107_plugins/linkwords/languages/Russian_log.php` | exists |
| `e107_plugins/list_new/languages/English.php` | `e107_plugins/list_new/languages/Russian.php` | exists |
| `e107_plugins/list_new/languages/English_admin_list_new.php` | `e107_plugins/list_new/languages/Russian_admin_list_new.php` | exists |
| `e107_plugins/list_new/languages/English_global.php` | `e107_plugins/list_new/languages/Russian_global.php` | exists |
| `e107_plugins/login_menu/languages/English.php` | `e107_plugins/login_menu/languages/Russian.php` | exists |
| `e107_plugins/navigation/languages/English/English_global.php` | `e107_plugins/navigation/languages/Russian/Russian_global.php` | exists |
| `e107_plugins/newforumposts_main/languages/English.php` | `e107_plugins/newforumposts_main/languages/Russian.php` | exists |
| `e107_plugins/news/languages/English.php` | `e107_plugins/news/languages/Russian.php` | exists |
| `e107_plugins/news/languages/English_admin.php` | `e107_plugins/news/languages/Russian_admin.php` | exists |
| `e107_plugins/news/languages/English_global.php` | `e107_plugins/news/languages/Russian_global.php` | exists |
| `e107_plugins/newsfeed/languages/English_admin.php` | `e107_plugins/newsfeed/languages/Russian_admin.php` | exists |
| `e107_plugins/newsfeed/languages/English_frontpage.php` | `e107_plugins/newsfeed/languages/Russian_frontpage.php` | exists |
| `e107_plugins/newsfeed/languages/English_global.php` | `e107_plugins/newsfeed/languages/Russian_global.php` | exists |
| `e107_plugins/newsfeed/languages/English_newsfeed.php` | `e107_plugins/newsfeed/languages/Russian_newsfeed.php` | exists |
| `e107_plugins/newsletter/languages/English.php` | `e107_plugins/newsletter/languages/Russian.php` | exists |
| `e107_plugins/newsletter/languages/English_admin.php` | `e107_plugins/newsletter/languages/Russian_admin.php` | exists |
| `e107_plugins/newsletter/languages/English_global.php` | `e107_plugins/newsletter/languages/Russian_global.php` | exists |
| `e107_plugins/online/languages/English.php` | `e107_plugins/online/languages/Russian.php` | exists |
| `e107_plugins/page/languages/English/English_global.php` | `e107_plugins/page/languages/Russian/Russian_global.php` | exists |
| `e107_plugins/pm/languages/English.php` | `e107_plugins/pm/languages/Russian.php` | exists |
| `e107_plugins/pm/languages/English_admin.php` | `e107_plugins/pm/languages/Russian_admin.php` | exists |
| `e107_plugins/pm/languages/English_global.php` | `e107_plugins/pm/languages/Russian_global.php` | exists |
| `e107_plugins/pm/languages/English_log.php` | `e107_plugins/pm/languages/Russian_log.php` | exists |
| `e107_plugins/pm/languages/English_mailer.php` | `e107_plugins/pm/languages/Russian_mailer.php` | exists |
| `e107_plugins/poll/languages/English.php` | `e107_plugins/poll/languages/Russian.php` | exists |
| `e107_plugins/poll/languages/English_admin_poll.php` | `e107_plugins/poll/languages/Russian_admin_poll.php` | exists |
| `e107_plugins/poll/languages/English_global.php` | `e107_plugins/poll/languages/Russian_global.php` | exists |
| `e107_plugins/rss_menu/languages/English_admin_rss_menu.php` | `e107_plugins/rss_menu/languages/Russian_admin_rss_menu.php` | exists |
| `e107_plugins/rss_menu/languages/English_global.php` | `e107_plugins/rss_menu/languages/Russian_global.php` | exists |
| `e107_plugins/signin/languages/English/English_front.php` | `e107_plugins/signin/languages/Russian/Russian_front.php` | exists |
| `e107_plugins/siteinfo/languages/English.php` | `e107_plugins/siteinfo/languages/Russian.php` | exists |
| `e107_plugins/social/languages/English/English_admin.php` | `e107_plugins/social/languages/Russian/Russian_admin.php` | exists |
| `e107_plugins/social/languages/English/English_front.php` | `e107_plugins/social/languages/Russian/Russian_front.php` | exists |
| `e107_plugins/social/languages/English/English_global.php` | `e107_plugins/social/languages/Russian/Russian_global.php` | exists |
| `e107_plugins/tagcloud/languages/English/English_admin.php` | `e107_plugins/tagcloud/languages/Russian/Russian_admin.php` | exists |
| `e107_plugins/tagcloud/languages/English/English_global.php` | `e107_plugins/tagcloud/languages/Russian/Russian_global.php` | exists |
| `e107_plugins/tinymce4/languages/English_admin.php` | `e107_plugins/tinymce4/languages/Russian_admin.php` | exists |
| `e107_plugins/user/languages/English.php` | `e107_plugins/user/languages/Russian.php` | exists |
| `e107_plugins/user/languages/English_global.php` | `e107_plugins/user/languages/Russian_global.php` | exists |
| `e107_themes/_blank/languages/English.php` | `e107_themes/_blank/languages/Russian.php` | exists |
| `e107_themes/bootstrap3/languages/English_admin.php` | `e107_themes/bootstrap3/languages/Russian_admin.php` | exists |
| `e107_themes/bootstrap5/languages/English.php` | `e107_themes/bootstrap5/languages/Russian.php` | exists |
| `e107_themes/bootstrap5/languages/English_admin.php` | `e107_themes/bootstrap5/languages/Russian_admin.php` | exists |
| `e107_languages/English/admin/help/index.html` | `e107_languages/Russian/admin/help/index.html` | exists |

## Files converted (163)

Every converted file was checked: `php -l`, include in an isolated PHP process, returned array identical (keys, order, values) to the constants the old file defined.

- `e107_languages/Russian/Russian.php` (130 keys)
- `e107_languages/Russian/admin/lan_admin.php` (426 keys)
- `e107_languages/Russian/admin/lan_admin_log.php` (91 keys)
- `e107_languages/Russian/admin/lan_administrator.php` (39 keys)
- `e107_languages/Russian/admin/lan_banlist.php` (134 keys)
- `e107_languages/Russian/admin/lan_cache.php` (26 keys)
- `e107_languages/Russian/admin/lan_cpage.php` (46 keys)
- `e107_languages/Russian/admin/lan_cron.php` (106 keys)
- `e107_languages/Russian/admin/lan_db.php` (135 keys)
- `e107_languages/Russian/admin/lan_db_verify.php` (21 keys)
- `e107_languages/Russian/admin/lan_docs.php` (5 keys)
- `e107_languages/Russian/admin/lan_e107_update.php` (39 keys)
- `e107_languages/Russian/admin/lan_emoticon.php` (28 keys)
- `e107_languages/Russian/admin/lan_eurl.php` (82 keys)
- `e107_languages/Russian/admin/lan_fileinspector.php` (70 keys)
- `e107_languages/Russian/admin/lan_filemanager.php` (25 keys)
- `e107_languages/Russian/admin/lan_fla.php` (11 keys)
- `e107_languages/Russian/admin/lan_footer.php` (20 keys)
- `e107_languages/Russian/admin/lan_frontpage.php` (12 keys)
- `e107_languages/Russian/admin/lan_header.php` (6 keys)
- `e107_languages/Russian/admin/lan_image.php` (180 keys)
- `e107_languages/Russian/admin/lan_lancheck.php` (36 keys)
- `e107_languages/Russian/admin/lan_language.php` (58 keys)
- `e107_languages/Russian/admin/lan_links.php` (33 keys)
- `e107_languages/Russian/admin/lan_log_messages.php` (231 keys)
- `e107_languages/Russian/admin/lan_mailout.php` (248 keys)
- `e107_languages/Russian/admin/lan_menus.php` (44 keys)
- `e107_languages/Russian/admin/lan_message.php` (13 keys)
- `e107_languages/Russian/admin/lan_meta.php` (10 keys)
- `e107_languages/Russian/admin/lan_newspost.php` (128 keys)
- `e107_languages/Russian/admin/lan_notify.php` (30 keys)
- `e107_languages/Russian/admin/lan_phpinfo.php` (8 keys)
- `e107_languages/Russian/admin/lan_plugin.php` (258 keys)
- `e107_languages/Russian/admin/lan_prefs.php` (275 keys)
- `e107_languages/Russian/admin/lan_search.php` (33 keys)
- `e107_languages/Russian/admin/lan_theme.php` (113 keys)
- `e107_languages/Russian/admin/lan_ugflag.php` (6 keys)
- `e107_languages/Russian/admin/lan_updateadmin.php` (7 keys)
- `e107_languages/Russian/admin/lan_upload.php` (43 keys)
- `e107_languages/Russian/admin/lan_userclass2.php` (48 keys)
- `e107_languages/Russian/admin/lan_users.php` (215 keys)
- `e107_languages/Russian/admin/lan_users_extended.php` (95 keys)
- `e107_languages/Russian/admin/lan_validator.php` (22 keys)
- `e107_languages/Russian/admin/lan_wmessage.php` (7 keys)
- `e107_languages/Russian/lan_comment.php` (65 keys)
- `e107_languages/Russian/lan_contact.php` (25 keys)
- `e107_languages/Russian/lan_date.php` (23 keys)
- `e107_languages/Russian/lan_email.php` (23 keys)
- `e107_languages/Russian/lan_error.php` (51 keys)
- `e107_languages/Russian/lan_form_handler.php` (18 keys)
- `e107_languages/Russian/lan_fpw.php` (35 keys)
- `e107_languages/Russian/lan_installer.php` (108 keys)
- `e107_languages/Russian/lan_library_manager.php` (20 keys)
- `e107_languages/Russian/lan_login.php` (37 keys)
- `e107_languages/Russian/lan_mail_handler.php` (7 keys)
- `e107_languages/Russian/lan_membersonly.php` (6 keys)
- `e107_languages/Russian/lan_news.php` (29 keys)
- `e107_languages/Russian/lan_notify.php` (15 keys)
- `e107_languages/Russian/lan_np.php` (13 keys)
- `e107_languages/Russian/lan_online.php` (49 keys)
- `e107_languages/Russian/lan_page.php` (14 keys)
- `e107_languages/Russian/lan_print.php` (4 keys)
- `e107_languages/Russian/lan_rate.php` (18 keys)
- `e107_languages/Russian/lan_ren_help.php` (65 keys)
- `e107_languages/Russian/lan_search.php` (92 keys)
- `e107_languages/Russian/lan_signup.php` (108 keys)
- `e107_languages/Russian/lan_sitedown.php` (3 keys)
- `e107_languages/Russian/lan_sitelinks.php` (1 keys)
- `e107_languages/Russian/lan_submitnews.php` (19 keys)
- `e107_languages/Russian/lan_top.php` (14 keys)
- `e107_languages/Russian/lan_upload.php` (38 keys)
- `e107_languages/Russian/lan_upload_handler.php` (19 keys)
- `e107_languages/Russian/lan_user.php` (110 keys)
- `e107_languages/Russian/lan_user_extended.php` (44 keys)
- `e107_languages/Russian/lan_user_select.php` (6 keys)
- `e107_languages/Russian/lan_userclass.php` (13 keys)
- `e107_languages/Russian/lan_userposts.php` (17 keys)
- `e107_languages/Russian/lan_usersettings.php` (84 keys)
- `e107_plugins/_blank/languages/Russian/Russian_global.php` (3 keys)
- `e107_plugins/alt_auth/languages/Russian/Russian_log.php` (3 keys)
- `e107_plugins/alt_auth/languages/Russian/admin_alt_auth.php` (96 keys)
- `e107_plugins/alt_auth/languages/Russian/admin_e107db_conf.php` (7 keys)
- `e107_plugins/alt_auth/languages/Russian/admin_importdb_conf.php` (4 keys)
- `e107_plugins/alt_auth/languages/Russian/admin_ldap_conf.php` (17 keys)
- `e107_plugins/alt_auth/languages/Russian/admin_otherdb_conf.php` (17 keys)
- `e107_plugins/alt_auth/languages/Russian/admin_radius_conf.php` (7 keys)
- `e107_plugins/banner/languages/Russian_admin.php` (33 keys)
- `e107_plugins/banner/languages/Russian_front.php` (17 keys)
- `e107_plugins/banner/languages/Russian_global.php` (3 keys)
- `e107_plugins/blogcalendar_menu/languages/Russian.php` (7 keys)
- `e107_plugins/chatbox_menu/languages/Russian/Russian.php` (22 keys)
- `e107_plugins/chatbox_menu/languages/Russian/Russian_global.php` (14 keys)
- `e107_plugins/chatbox_menu/languages/Russian/admin_chatbox_menu.php` (19 keys)
- `e107_plugins/comment_menu/languages/Russian.php` (11 keys)
- `e107_plugins/download/languages/Russian/Russian_admin.php` (158 keys)
- `e107_plugins/download/languages/Russian/Russian_front.php` (36 keys)
- `e107_plugins/download/languages/Russian/Russian_global.php` (8 keys)
- `e107_plugins/download/languages/Russian/Russian_log.php` (11 keys)
- `e107_plugins/faqs/languages/Russian/Russian_admin.php` (41 keys)
- `e107_plugins/faqs/languages/Russian/Russian_front.php` (16 keys)
- `e107_plugins/faqs/languages/Russian/Russian_global.php` (6 keys)
- `e107_plugins/featurebox/languages/Russian_admin_featurebox.php` (19 keys)
- `e107_plugins/featurebox/languages/Russian_global.php` (5 keys)
- `e107_plugins/forum/languages/Russian/Russian_admin.php` (127 keys)
- `e107_plugins/forum/languages/Russian/Russian_front.php` (259 keys)
- `e107_plugins/forum/languages/Russian/Russian_global.php` (10 keys)
- `e107_plugins/forum/languages/Russian/Russian_menu.php` (15 keys)
- `e107_plugins/forum/languages/Russian/Russian_notify.php` (27 keys)
- `e107_plugins/forum/languages/Russian/Russian_search.php` (3 keys)
- `e107_plugins/gallery/languages/Russian/Russian_admin.php` (69 keys)
- `e107_plugins/gallery/languages/Russian/Russian_front.php` (2 keys)
- `e107_plugins/gallery/languages/Russian/Russian_global.php` (6 keys)
- `e107_plugins/gsitemap/languages/Russian_admin.php` (32 keys)
- `e107_plugins/gsitemap/languages/Russian_front.php` (1 keys)
- `e107_plugins/gsitemap/languages/Russian_global.php` (2 keys)
- `e107_plugins/gsitemap/languages/Russian_log.php` (4 keys)
- `e107_plugins/hero/languages/Russian/Russian_admin.php` (15 keys)
- `e107_plugins/hero/languages/Russian/Russian_global.php` (3 keys)
- `e107_plugins/import/languages/Russian_admin.php` (72 keys)
- `e107_plugins/import/languages/Russian_global.php` (3 keys)
- `e107_plugins/linkwords/languages/Russian_admin.php` (36 keys)
- `e107_plugins/linkwords/languages/Russian_global.php` (2 keys)
- `e107_plugins/linkwords/languages/Russian_log.php` (6 keys)
- `e107_plugins/list_new/languages/Russian.php` (52 keys)
- `e107_plugins/list_new/languages/Russian_admin_list_new.php` (90 keys)
- `e107_plugins/list_new/languages/Russian_global.php` (2 keys)
- `e107_plugins/login_menu/languages/Russian.php` (49 keys)
- `e107_plugins/navigation/languages/Russian/Russian_global.php` (1 keys)
- `e107_plugins/newforumposts_main/languages/Russian.php` (31 keys)
- `e107_plugins/news/languages/Russian.php` (5 keys)
- `e107_plugins/news/languages/Russian_admin.php` (12 keys)
- `e107_plugins/news/languages/Russian_global.php` (1 keys)
- `e107_plugins/newsfeed/languages/Russian_admin.php` (13 keys)
- `e107_plugins/newsfeed/languages/Russian_frontpage.php` (2 keys)
- `e107_plugins/newsfeed/languages/Russian_global.php` (2 keys)
- `e107_plugins/newsfeed/languages/Russian_newsfeed.php` (7 keys)
- `e107_plugins/newsletter/languages/Russian.php` (13 keys)
- `e107_plugins/newsletter/languages/Russian_admin.php` (38 keys)
- `e107_plugins/newsletter/languages/Russian_global.php` (2 keys)
- `e107_plugins/online/languages/Russian.php` (23 keys)
- `e107_plugins/page/languages/Russian/Russian_global.php` (2 keys)
- `e107_plugins/pm/languages/Russian.php` (85 keys)
- `e107_plugins/pm/languages/Russian_admin.php` (76 keys)
- `e107_plugins/pm/languages/Russian_global.php` (17 keys)
- `e107_plugins/pm/languages/Russian_log.php` (12 keys)
- `e107_plugins/pm/languages/Russian_mailer.php` (7 keys)
- `e107_plugins/poll/languages/Russian.php` (18 keys)
- `e107_plugins/poll/languages/Russian_admin_poll.php` (3 keys)
- `e107_plugins/poll/languages/Russian_global.php` (2 keys)
- `e107_plugins/rss_menu/languages/Russian_admin_rss_menu.php` (57 keys)
- `e107_plugins/rss_menu/languages/Russian_global.php` (4 keys)
- `e107_plugins/signin/languages/Russian/Russian_front.php` (11 keys)
- `e107_plugins/siteinfo/languages/Russian.php` (11 keys)
- `e107_plugins/social/languages/Russian/Russian_admin.php` (53 keys)
- `e107_plugins/social/languages/Russian/Russian_front.php` (14 keys)
- `e107_plugins/social/languages/Russian/Russian_global.php` (7 keys)
- `e107_plugins/tagcloud/languages/Russian/Russian_global.php` (2 keys)
- `e107_plugins/tinymce4/languages/Russian_admin.php` (8 keys)
- `e107_plugins/user/languages/Russian.php` (12 keys)
- `e107_plugins/user/languages/Russian_global.php` (2 keys)
- `e107_themes/_blank/languages/Russian.php` (9 keys)
- `e107_themes/bootstrap3/languages/Russian_admin.php` (11 keys)
- `e107_themes/bootstrap5/languages/Russian_admin.php` (9 keys)

Not converted, because they have no active definitions (only comments, like their English counterparts):

- `e107_languages/Russian/admin/lan_credits.php`
- `e107_plugins/banner/languages/Russian_menu_banner.php`
- `e107_plugins/featurebox/languages/Russian_front_featurebox.php`
- `e107_plugins/tagcloud/languages/Russian/Russian_admin.php`
- `e107_themes/bootstrap5/languages/Russian.php`

Admin help files (`admin/help/*.php`) are code, not definitions, in English and Russian; they were left as they are.

## Per file: keys added and placeholder fixes

| Russian file | Keys added | Placeholder fixes |
|---|---|---|
| `e107_languages/Russian/Russian.php` | 1 | - |
| `e107_languages/Russian/admin/lan_admin.php` | 14 | - |
| `e107_languages/Russian/admin/lan_admin_log.php` | 1 | - |
| `e107_languages/Russian/admin/lan_banlist.php` | 4 | - |
| `e107_languages/Russian/admin/lan_cpage.php` | 5 | - |
| `e107_languages/Russian/admin/lan_db.php` | 4 | - |
| `e107_languages/Russian/admin/lan_db_verify.php` | 8 | - |
| `e107_languages/Russian/admin/lan_image.php` | 3 | - |
| `e107_languages/Russian/admin/lan_lancheck.php` | 6 | - |
| `e107_languages/Russian/admin/lan_log_messages.php` | 5 | - |
| `e107_languages/Russian/admin/lan_newspost.php` | 2 | - |
| `e107_languages/Russian/admin/lan_plugin.php` | 3 | - |
| `e107_languages/Russian/admin/lan_prefs.php` | 21 | - |
| `e107_languages/Russian/admin/lan_theme.php` | 1 | - |
| `e107_languages/Russian/admin/lan_upload.php` | 1 | - |
| `e107_languages/Russian/admin/lan_users.php` | 1 | - |
| `e107_languages/Russian/lan_fpw.php` | 3 | - |
| `e107_languages/Russian/lan_installer.php` | 3 | - |
| `e107_languages/Russian/lan_page.php` | 1 | - |
| `e107_languages/Russian/lan_print.php` | 1 | - |
| `e107_languages/Russian/lan_signup.php` | 2 | - |
| `e107_languages/Russian/lan_submitnews.php` | 2 | - |
| `e107_plugins/download/languages/Russian/Russian_admin.php` | 0 | `LAN_DL_SECURITY_NGINX_SECURELINKMD5_EXPRESSION` |
| `e107_plugins/download/languages/Russian/Russian_front.php` | 1 | - |
| `e107_plugins/download/languages/Russian/Russian_log.php` | 4 | - |
| `e107_plugins/faqs/languages/Russian/Russian_admin.php` | 1 | - |
| `e107_plugins/featurebox/languages/Russian_admin_featurebox.php` | 6 | - |
| `e107_plugins/gallery/languages/Russian/Russian_admin.php` | 7 | - |
| `e107_plugins/linkwords/languages/Russian_admin.php` | 0 | `LAN_LW_HELP_01` |
| `e107_plugins/newsfeed/languages/Russian_admin.php` | 0 | `NFLAN_42` |
| `e107_plugins/pm/languages/Russian_global.php` | 2 | - |
| `e107_plugins/rss_menu/languages/Russian_admin_rss_menu.php` | 1 | - |

## Files added

| Russian file | Keys |
|---|---|
| `e107_languages/Russian/admin/lan_history.php` | 12 |
| `e107_languages/Russian/admin/lan_privacy.php` | 83 |

## Obsolete files deleted (18)

Define-format files with no English counterpart in upstream `master`. They remain in the `v2.3.14` branch.

- `e107_plugins/clock_menu/languages/Russian.php`
- `e107_plugins/clock_menu/languages/Russian_front.php`
- `e107_plugins/clock_menu/languages/admin/Russian.php`
- `e107_plugins/forum/languages/Russian/lan_forum.php`
- `e107_plugins/log/languages/Russian.php`
- `e107_plugins/log/languages/Russian_admin.php`
- `e107_plugins/log/languages/Russian_admin_log.php`
- `e107_plugins/log/languages/Russian_global.php`
- `e107_plugins/log/languages/Russian_log.php`
- `e107_plugins/log/languages/Russian_log_help.php`
- `e107_plugins/metaweblog/languages/Russian.php`
- `e107_plugins/pm/languages/Russian_admin_pm.php`
- `e107_plugins/tagwords/languages/Russian.php`
- `e107_plugins/trackback/languages/Russian_admin_trackback.php`
- `e107_plugins/trackback/languages/Russian_global.php`
- `e107_themes/bootstrap3/languages/Russian.php`
- `e107_themes/landingzero/languages/Russian.php`
- `e107_themes/landingzero/languages/Russian_admin.php`

Also deleted: admin help files with no English counterpart (code, not definitions):

- `e107_languages/Russian/admin/help/admin.php`
- `e107_languages/Russian/admin/help/cron.php`
- `e107_languages/Russian/admin/help/meta.php`

## Obsolete keys kept (114)

| Russian file | Obsolete keys |
|---|---|
| `e107_languages/Russian/admin/lan_banlist.php` | 15 |
| `e107_languages/Russian/admin/lan_cpage.php` | 1 |
| `e107_languages/Russian/admin/lan_cron.php` | 5 |
| `e107_languages/Russian/admin/lan_fla.php` | 1 |
| `e107_languages/Russian/admin/lan_message.php` | 13 |
| `e107_languages/Russian/admin/lan_upload.php` | 1 |
| `e107_languages/Russian/admin/lan_userclass2.php` | 1 |
| `e107_languages/Russian/lan_comment.php` | 3 |
| `e107_languages/Russian/lan_error.php` | 4 |
| `e107_languages/Russian/lan_print.php` | 1 |
| `e107_languages/Russian/lan_search.php` | 1 |
| `e107_languages/Russian/lan_submitnews.php` | 1 |
| `e107_languages/Russian/lan_upload.php` | 1 |
| `e107_languages/Russian/lan_user.php` | 1 |
| `e107_languages/Russian/lan_usersettings.php` | 29 |
| `e107_plugins/alt_auth/languages/Russian/admin_e107db_conf.php` | 2 |
| `e107_plugins/faqs/languages/Russian/Russian_admin.php` | 2 |
| `e107_plugins/forum/languages/Russian/Russian_menu.php` | 1 |
| `e107_plugins/login_menu/languages/Russian.php` | 4 |
| `e107_plugins/newsletter/languages/Russian_admin.php` | 2 |
| `e107_plugins/pm/languages/Russian_admin.php` | 21 |
| `e107_plugins/pm/languages/Russian_global.php` | 1 |
| `e107_plugins/poll/languages/Russian_admin_poll.php` | 2 |
| `e107_plugins/rss_menu/languages/Russian_admin_rss_menu.php` | 1 |

## Notes on the conversion

- Values that were PHP expressions in the define files (a constant concatenated into the text) were kept as the same expression, so they give the same value at runtime: `EPL_ADLAN_39`, `EPL_ADLAN_44` (lan_plugin), `TPVLAN_1`, `TPVLAN_15` (lan_theme), `LANINS_019` (lan_installer), `SHOW_COPY_HELP`, `SHOW_CONVERSION_HELP` (alt_auth, `TRUE`), `LAN_DL_SECURITY_DESCRIPTION`, `LAN_DL_SECURITY_LINK_EXPIRY_HELP` (download), `FORLAN_139` (forum), `NFLAN_42` (newsfeed), `COUNTER_L8` (siteinfo).
- `lan_email.php` and `lan_print.php` defined `PAGE_NAME` inside `if (!defined("PAGE_NAME"))`; it is now a plain array key with the same value.

## Decisions

- Upstream English writes some constants as literal text (`".e_PLUGIN."`, `".e_THEME."`, `".MIN_PHP_VERSION."`, `".e_ADMIN."`); the Russian values keep the working constant. The placeholder check therefore still reports `EPL_ADLAN_39`, `EPL_ADLAN_44`, `TPVLAN_15`, `LANINS_019`, `NFLAN_42`. Kept on purpose: the working constants are correct.
- `e107_plugins/linkwords/languages/Russian_admin.php` `LAN_LW_HELP_01`: upstream replaced the short sentence with a long HTML help text; the whole value was translated anew with the same HTML tags (approved for this key).
- Privacy tiers follow the Slovak pack: Functional = «Соединения с e107.org разрешены», Dark = «Без соединения с e107.org»; also used in `LAN_PRIVACY_STATE_DARK` and `ADLAN_PRIVACY_TIER_DARK_NO_CONTACT`.

## Checks

- `php -l`: passed for all 198 Russian PHP files mapped to upstream.
- Load check: every array-format Russian file returns an array that contains every key of its English `master` file; no file defines constants any more.
- No BOM in any file.
- Placeholder check: remaining mismatches only the 5 upstream literal-constant cases listed under Decisions.
- `Russian.xml`: `compatibility="2.4.0"` (as `Slovak.xml`), `date="2026-12-10"`.
