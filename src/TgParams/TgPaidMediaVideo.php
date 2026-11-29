<?php
namespace ProtocolLive\TelegramBotLibrary\TgParams;
use CURLFile;
use ProtocolLive\TelegramBotLibrary\TgEnums\TgPaidMediaType;
use ProtocolLive\TelegramBotLibrary\TgInterfaces\TgPaidMediaInterface;

/**
 * @author Protocol Corporation Ltda.
 * @link https://github.com/ProtocolLive/TelegramBotLibrary
 * @link https://core.telegram.org/bots/api#inputpaidmediavideo
 * @version 2026.11.28.00
 */
final class TgPaidMediaVideo
implements TgPaidMediaInterface{
  /**
   * @param string $Video File to send. Pass a file_id to send a file that exists on the Telegram servers (recommended), pass an HTTP URL for Telegram to get a file from the Internet, or pass “attach://<file_attach_name>” to upload a new one using multipart/form-data under <file_attach_name> name.
   * @param string|null $Thumbnail Thumbnail of the file sent; can be ignored if thumbnail generation for the file is supported server-side. The thumbnail should be in JPEG format and less than 200 kB in size. A thumbnail's width and height should not exceed 320. Ignored if the file is not uploaded using multipart/form-data. Thumbnails can't be reused and can only be uploaded as a new file, so you can pass “attach://<file_attach_name>” if the thumbnail was uploaded using multipart/form-data under <file_attach_name>.
   * @param string $Cover Cover for the video in the message. Pass a file_id to send a file that exists on the Telegram servers (recommended), pass an HTTP URL for Telegram to get a file from the Internet, or pass “attach://<file_attach_name>” to upload a new one using multipart/form-data under <file_attach_name> name.
   * @param int $Start Start timestamp for the video in the message
   * @param int $Width Video width
   * @param int $Height Video height
   * @param int $Duration Video duration in seconds
   * @param bool $Streaming If the uploaded video is suitable for streaming
   */
  public function __construct(
    public string $Video,
    public string|null $Thumbnail = null,
    public string|null $Cover = null,
    public int|null $Start = null,
    public int|null $Width = null,
    public int|null $Height = null,
    public int|null $Duration = null,
    public bool|null $Streaming = null,
  ){}

  public function ToArray():array{
    $return['type'] = TgPaidMediaType::Video->value;
    $return['media'] = is_file($this->Video) ? new CURLFile($this->Video) : $this->Video;
    if(empty($this->Thumbnail) === false):
      $return['thumbnail'] = is_file($this->Thumbnail) ? new CURLFile($this->Thumbnail) : $this->Thumbnail;
    endif;
    if(empty($this->Cover) === false):
      $return['cover'] = is_file($this->Cover) ? new CURLFile($this->Cover) : $this->Cover;
    endif;
    if($this->Start !== null):
      $return['start_timestamp'] = $this->Start;
    endif;
    if($this->Width > 0):
      $return['width'] = $this->Width;
    endif;
    if($this->Height > 0):
      $return['height'] = $this->Height;
    endif;
    if($this->Duration > 0):
      $return['duration'] = $this->Duration;
    endif;
    if($this->Streaming):
      $return['supports_streaming'] = true;
    endif;
    return $return;
  }
}