<?php
namespace ProtocolLive\TelegramBotLibrary\TgParams;
use ProtocolLive\TelegramBotLibrary\TblObjects\{
  TblEntities,
  TblException
};
use ProtocolLive\TelegramBotLibrary\TgEnums\TgParseMode;
use ProtocolLive\TelegramBotLibrary\TgInterfaces\TgInputMediaInterface;
use ProtocolLive\TelegramBotLibrary\TgObjects\TgCaptionable;

/**
 * @author Protocol Corporation Ltda.
 * @link https://github.com/ProtocolLive/TelegramBotLibrary
 * @link https://core.telegram.org/bots/api#inputmediaaudio
 * @version 2026.11.28.01
 */
final class TgInputMediaAudio
implements TgInputMediaInterface{
  /**
   * @param string $Audio File to send. Pass a file_id to send a file that exists on the Telegram servers (recommended), pass an HTTP URL for Telegram to get a file from the Internet, or pass “attach://<file_attach_name>” to upload a new one using multipart/form-data under <file_attach_name> name.
   * @param string $Thumbnail Optional. Thumbnail of the file sent; can be ignored if thumbnail generation for the file is supported server-side. The thumbnail should be in JPEG format and less than 200 kB in size. A thumbnail's width and height should not exceed 320. Ignored if the file is not uploaded using multipart/form-data. Thumbnails can't be reused and can be only uploaded as a new file, so you can pass “attach://<file_attach_name>” if the thumbnail was uploaded using multipart/form-data under <file_attach_name>.
   * @param string $Caption Optional. Caption of the audio to be sent, 0-1024 characters after entities parsing
   * @param TgParseMode|null $ParseMode Optional. Mode for parsing entities in the audio caption. See formatting options for more details.
   * @param TblEntities $Entities Optional. List of special entities that appear in the caption, which can be specified instead of parse_mode
   * @param int $Duration Optional. Duration of the audio in seconds
   * @param string $Performer Optional. Performer of the audio
   * @param string $Title Optional. Title of the audio
   * @throws TblException
   */
  public function __construct(
    public string $Audio,
    public string|null $Thumbnail = null,
    public string|null $Caption = null,
    public TgParseMode|null $ParseMode = null,
    public TblEntities|null $Entities = null,
    public int|null $Duration = null,
    public string|null $Performer = null,
    public string|null $Title = null
  ){
    TgCaptionable::CheckLimitCaption($Caption);
  }

  public function ToArray():array{
    $param['type'] = 'audio';
    $param['media'] = $this->Audio;
    if($this->Thumbnail !== null):
      $param['thumb'] = $this->Thumbnail;
    endif;
    TgCaptionable::Build(get_defined_vars(), $param);
    if($this->Duration !== null):
      $param['duration'] = $this->Duration;
    endif;
    if($this->Performer !== null):
      $param['performer'] = $this->Performer;
    endif;
    if($this->Title !== null):
      $param['title'] = $this->Title;
    endif;
    return $param;
  }
}