<?php

namespace Acquia\ContentHubClient;

use GuzzleHttp\Utils;

/**
 * Content Hub Descriptor provides Version and user agent string.
 */
final class ContentHubDescriptor {

  /**
   * Library version for client.
   */
  public const LIB_VERSION = '3.10.x-dev';

  /**
   * Library name for client.
   */
  public const LIBRARYNAME = 'AcquiaContentHubPHPLib';

  /**
   * Returns default user agent string.
   *
   * @return string
   *   User agent string.
   */
  public static function userAgent(): string {
    // Guzzle 6 only has the function, Guzzle 8 only has the Utils method.
    $guzzle_agent = method_exists(Utils::class, 'defaultUserAgent')
      ? Utils::defaultUserAgent()
      : \GuzzleHttp\default_user_agent();

    return self::LIBRARYNAME . '/' . self::LIB_VERSION . ' ' . $guzzle_agent;
  }

}
