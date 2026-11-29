<?php
namespace ProtocolLive\TelegramBotLibrary\TgParams;
use CURLFile;
use ProtocolLive\TelegramBotLibrary\TgEnums\TgPaidMediaType;
use ProtocolLive\TelegramBotLibrary\TgInterfaces\TgPaidMediaInterface;

/**
 * @author Protocol Corporation Ltda.
 * @link https://github.com/ProtocolLive/TelegramBotLibrary
 * @link https://core.telegram.org/bots/api#inputpaidmediaphoto
 * @version 2026.11.28.00
 */
final class TgPaidMediaPhoto
implements TgPaidMediaInterface{
  /**
   * @param string $Photo File to send. Pass a file_id to send a file that exists on the Telegram servers (recommended), pass an HTTP URL for Telegram to get a file from the Internet, or pass “attach://<file_attach_name>” to upload a new one using multipart/form-data under <file_attach_name> name.
   */
  public function __construct(
    public string $Photo
  ){}

  public function ToArray():array{
    $return['type'] = TgPaidMediaType::Photo->value;
    $return['media'] = is_file($this->Photo) ? new CURLFile($this->Photo) : $this->Photo;
    return $return;
  }
}