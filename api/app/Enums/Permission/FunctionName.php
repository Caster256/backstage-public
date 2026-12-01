<?php

namespace App\Enums\Permission;

use Illuminate\Support\Collection;

enum FunctionName: string
{
    /**
     * 頁籤第一層
     */
    case BACKSTAGE_MENU_SYSTEM = 'backstage menu system';
    // case BACKSTAGE_MENU_FACILITY = 'backstage menu facility';
    case BACKSTAGE_MENU_BASIC_DATA = 'backstage menu basic data';
    case BACKSTAGE_MENU_DEPARTMENT = 'backstage menu department';
    case BACKSTAGE_MENU_USER = 'backstage menu user';
    case BACKSTAGE_MENU_ROLE = 'backstage menu role';
    case BACKSTAGE_MENU_MEDICAL_ORDER = 'backstage menu medical order';
    case BACKSTAGE_MENU_OCCUPATIONAL_INJURY = 'backstage menu occupational injury';
    case BACKSTAGE_MENU_OCCUPATIONAL_INJURY_CODE = 'backstage menu occupational injury code';
    case BACKSTAGE_MENU_OCCUPATIONAL_INJURY_PACKAGE = 'backstage menu occupational injury package';
    case BACKSTAGE_MENU_SPECIAL_OPERATIONS = 'backstage menu special operations';
    case BACKSTAGE_MENU_BUSINESS_OPERATION_MANAGEMENT = 'backstage menu business operation management';
    case BACKSTAGE_MENU_CLIENT_MANAGEMENT = 'backstage menu client management';

    case BACKSTAGE_MENU_ASSET = 'backstage menu asset';
    case BACKSTAGE_MENU_EMPLOYEE = 'backstage menu employee';
    case BACKSTAGE_MENU_EQUIPMENT_ASSET = 'backstage menu equipment asset';
    case BACKSTAGE_MENU_VEHICLE = 'backstage menu vehicle';
    case BACKSTAGE_MENU_INSTRUMENT= 'backstage menu instrument';
    case BACKSTAGE_MENU_CONSUMABLE = 'backstage menu consumable';
    case BACKSTAGE_MENU_STOCK = 'backstage menu stock';
    case BACKSTAGE_MENU_STOCK_IN = 'backstage menu stock in';
    case BACKSTAGE_MENU_STOCK_OUT = 'backstage menu stock out';
    case BACKSTAGE_MENU_REQUISITION = 'backstage menu requisition';
    case BACKSTAGE_MENU_CALENDAR = 'backstage menu calendar';
    case BACKSTAGE_MENU_ANNOUNCEMENT_MANAGEMENT = 'backstage menu announcement management';
    case BACKSTAGE_MENU_CLIENT = 'backstage menu client';
    case BACKSTAGE_MENU_CLIENT_CONTACT_PEOPLE = 'backstage menu client contact people';
    case BACKSTAGE_MENU_CLIENT_FACTORY = 'backstage menu client factory';
    case BACKSTAGE_MENU_CLIENT_CONTACT_RECORD = 'backstage menu client contact record';
    case BACKSTAGE_MENU_PRODUCT = 'backstage menu product';
    case BACKSTAGE_MENU_SUPPLIER = 'backstage menu supplier';
    case BACKSTAGE_MENU_CONTRACT = 'backstage menu contract';
    case BACKSTAGE_MENU_QUOTATION = 'backstage menu quotation';
    case BACKSTAGE_MENU_DELIVERY_ORDER = 'backstage menu delivery order';
    case BACKSTAGE_MENU_DELIVERY_ORDER_EXTERNAL_GROUP_STATION = 'backstage menu delivery order external group station';
    case BACKSTAGE_MENU_QUALIFIED_LIST = 'backstage menu qualified list';
    case BACKSTAGE_MENU_CHECKUP_CLIENT = 'backstage menu checkup client';
    case BACKSTAGE_MENU_CHECKUP_CASE = 'backstage menu checkup case';
    case BACKSTAGE_MENU_CHECKUP_CASE_STATUS = 'backstage menu checkup case status';
    case BACKSTAGE_MENU_JOB_DISPATCH = 'backstage menu job dispatch';
    case BACKSTAGE_MENU_SURVEY = 'backstage menu survey';
    case BACKSTAGE_MENU_SURVEY_STRUCTURE = 'backstage menu survey structure';
    case BACKSTAGE_MENU_SURVEY_CONTENT = 'backstage menu survey content';
    case BACKSTAGE_MENU_SPECIAL_SURVEY_BANK = 'backstage menu special survey bank';
    case BACKSTAGE_MENU_SURVEY_QUESTION_TEMPLATE = 'backstage menu survey question template';
    case BACKSTAGE_MENU_SURVEY_RESPONSES = 'backstage menu survey responses';
    case BACKSTAGE_MENU_CLIENT_SURVEY = 'backstage menu client survey';
    case BACKSTAGE_MENU_EVENT_SURVEY = 'backstage menu event survey';
    case BACKSTAGE_MENU_USAGE_SURVEY = 'backstage menu usage survey';
    case BACKSTAGE_MENU_SURVEY_RESPONSE_RECORD = 'backstage menu survey responses record';
    case BACKSTAGE_MENU_RESULT_SURVEY = 'backstage menu result survey';
    case BACKSTAGE_MENU_JOB_DISPATCH_RESULT_SURVEY = 'backstage menu job dispatch result survey';
    case BACKSTAGE_MENU_CHECK_IN_MANAGEMENT = 'backstage menu check in management';
    case BACKSTAGE_MENU_OFFSITE_CHECKUP_PREPARATION = 'backstage menu offsite checkup preparation';
    case BACKSTAGE_MENU_OFFSITE_WRITE_BACK_PREPARATION = 'backstage menu offsite write back preparation';
    case BACKSTAGE_MENU_CHECK_IN_OPERATION = 'backstage menu check in operation';
    case BACKSTAGE_MENU_CHECK_IN_ANOMALY_RECORD = 'backstage menu check in anomaly record';
    case BACKSTAGE_MENU_CHECK_IN_COUNTER_MANAGEMENT = 'backstage menu check in counter management';
    case BACKSTAGE_MENU_CHECK_IN_OPERATION_DASHBOARD = 'backstage menu check in operation dashboard';
    case BACKSTAGE_MENU_CHARGE_OPERATION = 'backstage menu charge operation';
    case BACKSTAGE_MENU_CHARGE_RECEIPT_SETTINGS = 'backstage menu charge receipt settings';
    case BACKSTAGE_MENU_CHARGE_COMBINED_RECEIPTS = 'backstage menu charge combined receipts';
    case BACKSTAGE_MENU_OFFSITE_CHARGE_RECORDS = 'backstage menu offsite charge records';
    case BACKSTAGE_MENU_ONSITE_CHARGE_RECORDS = 'backstage menu onsite charge records';
    case BACKSTAGE_MENU_IN_HOUSE_EXAM = 'backstage menu in house exam';
    case BACKSTAGE_MENU_MOBILE_EXAM = 'backstage menu mobile exam';
    case BACKSTAGE_MENU_BARCODE_PRINT = 'backstage menu barcode print';
    case BACKSTAGE_MENU_BARCODE_PARAMS = 'backstage menu barcode params';
    case BACKSTAGE_MENU_LABEL_TEMPLATES = 'backstage menu label templates';
    case BACKSTAGE_MENU_PC_AUTHORIZATION = 'backstage menu pc authorization';
    case BACKSTAGE_MENU_CHANGE_COUNTER_MANAGEMENT = 'backstage menu change counter management';
    case BACKSTAGE_MENU_CHECKPOINT = 'backstage menu checkpoint';
    case BACKSTAGE_MENU_INPUT_RESULTS = 'backstage menu input results';
    case BACKSTAGE_MENU_REPORT_ASSIGNMENT_MANAGEMENT = 'backstage menu report assignment management';
    case BACKSTAGE_MENU_HEALTH_LEVEL_MANAGEMENT = 'backstage menu health level management';

    /**
     * 頁籤其他層
     */
    case FACILITY = 'facility';
    case DEPARTMENT = 'department';
    case USER = 'user';
    case ROLE = 'role';
    case MEDICAL_ORDER = 'medical order';
    case OCCUPATIONAL_INJURY_CODE = 'occupational injury code';
    case OCCUPATIONAL_INJURY_PACKAGE = 'occupational injury package';
    case SPECIAL_OPERATIONS = 'special operations';
    case EMPLOYEE = 'employee';
    case VEHICLE = 'vehicle';
    case INSTRUMENT = 'instrument';
    case CONSUMABLE = 'consumable';
    case STOCK = 'stock';
    case STOCK_IN = 'stock in';
    case STOCK_OUT = 'stock out';
    case REQUISITION = 'requisition';
    case CALENDAR = 'calendar';
    // case ACCESS_LOG = 'access log';
    case ANNOUNCEMENT_MANAGEMENT = 'announcement management';
    case CLIENT = 'client';
    case CLIENT_CONTACT_PEOPLE = 'client contact people';
    case CLIENT_FACTORY = 'client factory';
    case CLIENT_CONTACT_RECORD = 'client contact record';
    case PRODUCT = 'product';
    case SUPPLIER = 'supplier';
    case QUOTATION = 'quotation';
    case CONTRACT = 'contract';
    case DELIVERY_ORDER = 'delivery order';
    case DELIVERY_ORDER_EXTERNAL_GROUP_STATION = 'delivery order external group station';
    case QUALIFIED_LIST = 'qualified list';
    case CHECKUP_CLIENT = 'checkup client';
    case CHECKUP_CASE = 'checkup case';
    case CHECKUP_CASE_STATUS = 'checkup case status';
    case JOB_DISPATCH = 'job dispatch';
    case SURVEY_CONTENT = 'survey content';
    case SPECIAL_SURVEY_BANK = 'special survey bank';
    case SURVEY_QUESTION_TEMPLATE = 'survey question template';
    case CLIENT_SURVEY = 'client survey';
    case EVENT_SURVEY = 'event survey';
    case USAGE_SURVEY = 'usage survey';
    case RESULT_SURVEY = 'result survey';
    case JOB_DISPATCH_RESULT_SURVEY = 'job dispatch result survey';
    case CHECK_IN_OPERATION = 'check in operation';
    case CHECK_IN_COUNTER_MANAGEMENT = 'check in counter management';
    case IN_HOUSE_EXAM = 'in house exam';
    case MOBILE_EXAM = 'mobile exam';
    case BARCODE_PRINT = 'barcode print';
    case BARCODE_PARAMS = 'barcode params';
    case LABEL_TEMPLATES = 'label templates';
    case CHANGE_COUNTER_MANAGEMENT = 'change counter management';
    case PC_AUTHORIZATION= 'pc authorization';
    case CHARGE = 'charge';
    case CHARGE_RECEIPT_SETTINGS = 'charge receipt settings';
    case CHARGE_RECEIPT_SETTINGS_PREFIXES = 'charge receipt settings prefixes';
    case CHARGE_COMBINED_RECEIPTS = 'charge combined receipts';
    case CHECKPOINT = 'checkpoint';
    case HEALTH_LEVEL_MANAGEMENT = 'health level management';

    /**
     * menu 的名稱
     *
     * @return string
     */
    public function menuName(): string
    {
        return match($this) {
            self::BACKSTAGE_MENU_SURVEY => '問卷作業管理',
            self::BACKSTAGE_MENU_SURVEY_RESPONSES => '問卷填寫管理',
            self::BACKSTAGE_MENU_CLIENT_SURVEY => '報價單問卷管理',
            self::BACKSTAGE_MENU_EVENT_SURVEY => '公開問卷事件管理',
            self::BACKSTAGE_MENU_USAGE_SURVEY => '問卷使用狀況查詢',
            self::BACKSTAGE_MENU_CHECK_IN_MANAGEMENT => '報到作業管理',
            self::BACKSTAGE_MENU_CHANGE_COUNTER_MANAGEMENT => '切換櫃點',
            self::BACKSTAGE_MENU_CHECK_IN_COUNTER_MANAGEMENT => '報到櫃點管理',
            self::BACKSTAGE_MENU_OFFSITE_CHECKUP_PREPARATION => '外檢前置作業',
            self::BACKSTAGE_MENU_OFFSITE_WRITE_BACK_PREPARATION => '外檢資料回寫',
            self::BACKSTAGE_MENU_BARCODE_PRINT => '條碼列印',
            self::BACKSTAGE_MENU_BARCODE_PARAMS => '條碼參數管理',
            self::BACKSTAGE_MENU_LABEL_TEMPLATES => '標籤模板管理',
            self::BACKSTAGE_MENU_PC_AUTHORIZATION => 'PC授權管理',
            self::BACKSTAGE_MENU_CHECKPOINT => '檢查站站點管理',
            self::BACKSTAGE_MENU_CHARGE_OPERATION => '收費作業',
            self::BACKSTAGE_MENU_CHARGE_RECEIPT_SETTINGS => '收據設定管理',
            self::BACKSTAGE_MENU_CHARGE_COMBINED_RECEIPTS => '合開清單管理',
            self::BACKSTAGE_MENU_OFFSITE_CHARGE_RECORDS => '外檢收費紀錄',
            self::BACKSTAGE_MENU_ONSITE_CHARGE_RECORDS => '到院收費紀錄',
            self::BACKSTAGE_MENU_INPUT_RESULTS => '檢驗結果登打',
            self::BACKSTAGE_MENU_REPORT_ASSIGNMENT_MANAGEMENT => '報告作業管理',
            self::BACKSTAGE_MENU_HEALTH_LEVEL_MANAGEMENT => '健康級數管理',
            default => ''
        };
    }

    /**
     * Get menu values.
     *
     * @return \Illuminate\Support\Collection
     */
    public static function menuValues(): Collection
    {
        return collect(self::cases())
            ->filter(fn ($case) => str($case->name)->startsWith('BACKSTAGE_MENU'))
            ->pluck('value');
    }

    /**
     * Get item values.
     *
     * @return \Illuminate\Support\Collection
     */
    public static function itemValues(): Collection
    {
        return collect(self::cases())
            ->filter(fn ($case) => !str($case->name)->startsWith('BACKSTAGE_MENU'))
            ->pluck('value');
    }
}
