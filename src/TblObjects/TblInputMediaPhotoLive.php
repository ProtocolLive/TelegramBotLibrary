<?php
namespace ProtocolLive\TelegramBotLibrary\TblObjects;
use ProtocolLive\TelegramBotLibrary\TgEnums\TgParseMode;
use ProtocolLive\TelegramBotLibrary\TgInterfaces\TgInputMediaInterface;
use ProtocolLive\TelegramBotLibrary\TgObjects\TgCaptionable;

/**
 * @author Protocol Corporation Ltda.
 * @link https://github.com/ProtocolLive/TelegramBotLibrary
 * @link https://core.telegram.org/bots/api#inputmedialivephoto
 * @version 2026.11.28.00
 */
final class TblInputMediaPhotoLive
implements TgInputMediaInterface{
  /**
   * Summary of __construct
   * @param string $Media Video of the live photo to send. Pass a file_id to send a file that exists on the Telegram servers (recommended) or pass “attach://<file_attach_name>” to upload a new one using multipart/form-data under <file_attach_name> name. More information on Sending Files ». Sending live photos by a URL is currently unsupported.
   * @param string $Photo The static photo to send. Pass a file_id to send a file that exists on the Telegram servers (recommended) or pass “attach://<file_attach_name>” to upload a new one using multipart/form-data under <file_attach_name> name. More information on Sending Files ». Sending live photos by a URL is currently unsupported.
   * @param string|null $Caption Caption of the live photo to be sent, 0-1024 characters after entities parsing
   * @param TgParseMode|null $ParseMode Mode for parsing entities in the live photo caption. See formatting options for more details.
   * @param TblEntities|null $Entities List of special entities that appear in the caption, which can be specified instead of parse_mode
   * @param bool $CaptionAbove If the caption must be shown above the message media
   * @param bool $Spoiler If the live photo needs to be covered with a spoiler animation
   */
  public function __construct(
    public string $Media,
    public string $Photo,
    public string|null $Caption = null,
    public TgParseMode|null $ParseMode = null,
    public TblEntities|null $Entities = null,
    public bool $CaptionAbove = false,
    public bool $Spoiler = false
  ){
    TgCaptionable::CheckLimitCaption($Caption);
  }

  public function ToArray():array{
    $param['type'] = 'live_photo';
    $param['media'] = $this->Media;
    $param['photo'] = $this->Photo;
        if(empty($this->Caption) === false):
      TgCaptionable::CheckLimitCaption($this->Caption);
      $param['caption'] = $this->Caption;
      if($this->Entities instanceof TblEntities):
        $param['caption_entities'] = $this->Entities->ToArray();
      else:
        $param['parse_mode'] = $this->ParseMode->value;
      endif;
      if($this->CaptionAbove):
        $param['show_caption_above_media'] = true;
      endif;
    endif;
    if($this->Spoiler):
      $param['has_spoiler'] = true;
    endif;
    return $param;
  }
}