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
final class TgPaidMediaPhotoLive
implements TgPaidMediaInterface{
  /**
   * @param string $Video Video of the live photo to send. Pass a file_id to send a file that exists on the Telegram servers (recommended) or pass “attach://<file_attach_name>” to upload a new one using multipart/form-data under <file_attach_name> name. More information on Sending Files ». Sending live photos by a URL is currently unsupported.
   * @param string $Photo The static photo to send. Pass a file_id to send a file that exists on the Telegram servers (recommended) or pass “attach://<file_attach_name>” to upload a new one using multipart/form-data under <file_attach_name> name. More information on Sending Files ». Sending live photos by a URL is currently unsupported.
   */
  public function __construct(
    public string $Video,
    public string $Photo
  ){}

  public function ToArray():array{
    $return['type'] = TgPaidMediaType::PhotoLive->value;
    $return['media'] = is_file($this->Video) ? new CURLFile($this->Video) : $this->Video;
    $return['photo'] = is_file($this->Photo) ? new CURLFile($this->Photo) : $this->Photo;
    return $return;
  }
}