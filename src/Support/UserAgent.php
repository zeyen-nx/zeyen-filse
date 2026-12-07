<?php


declare(strict_types=1);

namespace Zeyen\Filse\Support;

/**
 * User-Agent 自动检测：从当前 HTTP 请求上下文获取真实客户端 UA。
 *
 * 兼容 webman / Workerman 等 CLI 启动的框架——它们在处理 HTTP 请求时
 * 同样会填充 $_SERVER['HTTP_USER_AGENT']。
 * 纯 CLI 脚本（无 HTTP 上下文）时返回 null，由调用方降级到配置值。
 */
final class UserAgent
{
    /** SDK 内置默认标识，所有兜底场景统一使用 */
    public const DEFAULT = 'zeyen-filse/1.0 (Tornado)';

    /**
     * 从当前 HTTP 请求上下文检测 User-Agent。
     *
     * 优先级：$_SERVER['HTTP_USER_AGENT']（覆盖传统 SAPI 与 webman 等 CLI 框架）。
     * 纯 CLI / 队列 / 定时任务等无 HTTP 上下文时返回 null。
     */
    public static function detect(): ?string
    {
        $ua = $_SERVER['HTTP_USER_AGENT'] ?? null;
        if (!is_string($ua)) {
            return null;
        }

        $ua = trim($ua);
        if ($ua === '') {
            return null;
        }

        // 截断过长 UA，防止恶意超长字符串
        return mb_substr($ua, 0, 512);
    }
}
