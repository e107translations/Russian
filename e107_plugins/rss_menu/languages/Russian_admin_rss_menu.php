<?php
/*
 * e107 website system
 *
 * Copyright (C) 2008-2016 e107 Inc (e107.org)
 * Released under the terms and conditions of the
 * GNU General Public License (http://www.gnu.org/licenses/gpl.txt)
 * 
 *    e107 website system - Language File.
 */



return [
    'RSS_LAN05' => "Количество каналов (0=неактивно)",
    'RSS_MENU_L1' => " могут транслироваться, используя rss.",
    'RSS_MENU_L2' => "RSS Каналы",
    'RSS_MENU_L3' => "Новости",
    'RSS_MENU_L4' => "Комментарии",
    'RSS_MENU_L5' => "Темы форума",
    'RSS_MENU_L6' => "Сообщения форума",
    'RSS_MENU_L7' => "Посты в чате",
    'RSS_MENU_L8' => "Сообщения системы отслеживания ошибок",
    'RSS_MENU_L9' => "Загрузки",
    'RSS_NEWS' => "Новости",
    'RSS_COM' => "Комментарии",
    'RSS_ART' => "Статьи",
    'RSS_REV' => "Обзоры",
    'RSS_FT' => "Темы форума",
    'RSS_FP' => "Сообщения форума",
    'RSS_FSP' => "Отдельные посты форума",
    'RSS_BUG' => "Отслеживание ошибок",
    'RSS_FOR' => "Форум",
    'RSS_DL' => "Загрузки",
    //define("RSS_PLUGIN_LAN_1", "RSS");
    //define("RSS_PLUGIN_LAN_2", "RSS Feeds from your site");
    'RSS_PLUGIN_LAN_6' => "Транслируемые формaты",
    'RSS_PLUGIN_LAN_7' => "Трансляция новостей",
    'RSS_PLUGIN_LAN_8' => "Трансляция загрузок",
    'RSS_PLUGIN_LAN_9' => "Трансляция комментариев",
    'RSS_PLUGIN_LAN_10' => "Трансляция категорий новостей:",
    'RSS_PLUGIN_LAN_11' => "Трансляция категорий загрузок:",
    // define("RSS_PLUGIN_LAN_14", "Comments");
    'RSS_LAN_ADMINMENU_1' => "Свойства RSS",
    'RSS_LAN_ADMINMENU_2' => "Список",
    'RSS_LAN_ADMINMENU_4' => "Импортировать",
    'RSS_LAN_ERROR_1' => "Некорректная RSS трансляция! [вернуться к списку rss трансляций] ",
    'RSS_LAN_ERROR_2' => "В файле e107_config.php или в языковых файлах перед или после тегов &lt;? содержатся пробелы или символы ï»¿. Вы должны удалить их с помощью редактора текста в формате: utf-8 without BOM.",
    'RSS_LAN_ERROR_3' => "Пока еще не существует rss трансляций. [br]Пожалуйста, используйте функцию импорта, чтобы импортировать доступные rss трансляции, или создайте rss трансляцию вручную.",
    'RSS_LAN_ERROR_4' => "Пока еще нет доступных rss траснляций",
    'RSS_LAN_ERROR_5' => "Такой rss трансялции не существует",
    'RSS_LAN_ERROR_6' => "Не найдено rss трансляций для импорта",
    'RSS_LAN_ERROR_7' => "Некоторые необходимые поля не заполнены.",
    'RSS_LAN_ADMIN_1' => "Существующие RSS трансляции",
    //define("RSS_LAN_ADMIN_2", "Id");//LAN_ID
    //define("RSS_LAN_ADMIN_3", "Path");//LAN_PLUGIN_FOLDER
    //define("RSS_LAN_ADMIN_4", "Name");//LAN_NAME
    //define("RSS_LAN_ADMIN_5", "Url");//LAN_URL
    //define("RSS_LAN_ADMIN_6", "Text");//LAN_DESCRIPTION
    //define("RSS_LAN_ADMIN_7", "Limit");//LAN_LIMIT
    //define("RSS_LAN_ADMIN_8", "Visibility");//LAN_VISIBILITY
    //define("RSS_LAN_ADMIN_9", "Type");
    'RSS_LAN_ADMIN_10' => "Создание rss трансляции",
    'RSS_LAN_ADMIN_11' => "Импортирование rss трансляции",
    'RSS_LAN_ADMIN_12' => "ID Темы",
    //LAN_ID
    'RSS_LAN_ADMIN_13' => "Включить пункт Другие-новости в трансляцию Новостей?",
    //define("RSS_LAN_ADMIN_14", "Enable");//LAN_ENABLE
    'RSS_LAN_ADMIN_15' => "Выбор трансляции для импорта ...",
    'RSS_LAN_ADMIN_16' => "Импортировать?",
    'RSS_LAN_ADMIN_17' => "Импортировать выбранные трансляции",
    'RSS_LAN_ADMIN_18' => "rss трансляция(ии) импортированы",
    'RSS_LAN_ADMIN_19' => "Использовать аннотацию к новости как описание трансляции?",
    'RSS_LAN_ADMIN_21' => "активна и видима в списке rss трансляций",
    'RSS_LAN_ADMIN_22' => "активна и невидима в списке rss трансляций",
    'RSS_LAN_ADMIN_23' => "неактивна",
    'RSS_LAN_ADMIN_26' => "Выбрать Все",
    'RSS_LAN_ADMIN_27' => "Отменить выбор",
    //define("RSS_LAN_ADMIN_28", "Nothing changed - not saved");//LAN_NOCHANGE_NOTSAVED
    'RSS_LAN_ADMIN_31' => "Лимит записей rss трансляции обновлен",
    'RSS_LAN_ADMIN_32' => "",
    'RSS_LAN_ADMIN_33' => "Показывать картинку в трансляции новостей?",
    'RSS_LAN_ADMIN_34' => "Включить отдельные ленты для каждой категории новостей?",
    'RSS_LAN_0' => "RSS",
    'RSS_LAN_2' => "@nospam.com",
    'RSS_LAN_3' => "noauthor@nospam.com",
    // Admin log messages
    //-------------------
    /*
    define("LAN_AL_RSS_01","RSS feed deleted");
    define("LAN_AL_RSS_02","RSS feed created");
    define("LAN_AL_RSS_03","RSS feed updated");
    define("LAN_AL_RSS_04","RSS feed imported");
    define("LAN_AL_RSS_05","RSS limits updated");
    define("LAN_AL_RSS_06","RSS settings updated");
    define("LAN_AL_RSS_07","");
    */
];
