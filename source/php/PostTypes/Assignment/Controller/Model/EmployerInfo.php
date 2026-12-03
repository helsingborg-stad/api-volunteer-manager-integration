<?php /** @noinspection FunctionSpreadingInspection */

namespace APIVolunteerManagerIntegration\PostTypes\Assignment\Controller\Model;

use APIVolunteerManagerIntegration\Helper\WP;

class EmployerInfo
{
    public function data(): array
    {
        $toString            = fn(array $arr): array => [
            'icon'  => $arr['icon'],
            'value' => $arr['value'],
        ];
        $escapeValue         = static function (array $arr): array {
            $href = filter_var($arr['value'], FILTER_VALIDATE_URL) ? esc_url($arr['value']) : '';
            $text = esc_html($arr['value']);

            return array_merge($arr, [
                'value' => $href !== '' ? "<a href=\"{$href}\">{$text}</a>" : $text,
            ]);
        };
        $wrapValueWithLabel  = fn(array $arr): array => array_merge($arr, [
            'value' => ! empty($arr['label']) ? '<span>'.$arr['label'].':</span> '.$arr['value'] : $arr['value'],
        ]);

        $maybeReturnEmployerData = fn(array $arr
        ): array => ! empty($arr['employer']) || ! empty($arr['instructions']) ? $arr : [];

        return $maybeReturnEmployerData([
            'title'        => __(
                'About the employer',
                API_VOLUNTEER_MANAGER_INTEGRATION_TEXT_DOMAIN
            ),
            'instructions' => WP::getPostMeta('employer_about', ''),
            'employer'     =>
                array_map($toString,
                    array_map($wrapValueWithLabel,
                        array_map($escapeValue,
                            array_filter([
                                [
                                    'label' => null,
                                    'value' => trim(WP::getPostMeta('employer_name', '')),
                                    'icon'  => 'business',
                                ],
                                [
                                    'label' => null,
                                    'value' => trim(WP::getPostMeta('employer_website', '')),
                                    'icon'  => 'link',
                                ],

                            ], fn($arr) => ! empty($arr['value'])),
                        ),
                    ),
                ),
        ]);
    }
}