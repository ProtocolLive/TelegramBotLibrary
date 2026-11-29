<?php
namespace ProtocolLive\TelegramBotLibrary\TblTraits;
use ProtocolLive\TelegramBotLibrary\TblObjects\{
  TblBasics,
  TblEntities,
  TblException,
  TblMarkup,
  TblPhotoSendMulti
};
use ProtocolLive\TelegramBotLibrary\TgAuxiliary\TgEphemeralMessageParameters;
use ProtocolLive\TelegramBotLibrary\TgEnums\{
  TgMethods,
  TgParseMode
};
use ProtocolLive\TelegramBotLibrary\TgObjects\{
  TgCaptionable,
  TgPhoto,
  TgPhotoLive
};
use ProtocolLive\TelegramBotLibrary\TgParams\{
  TgReplyParams,
  TgSuggestedPostParameters
};

/**
 * @author Protocol Corporation Ltda.
 * @link https://github.com/ProtocolLive/TelegramBotLibrary
 * @version 2026.11.28.00
 */
trait TblPhotoTrait{
  /**
   * Use this method to send live photos
   * @param int|string $Chat Unique identifier for the target chat or username of the target bot, supergroup, or channel in the format @username; required unless the message is sent as an ephemeral reply to a callback query
   * @param string $PhotoLive Live photo video to send. The video must be no longer than 10 seconds and must not exceed 10 MB in size. Pass a file_id as String to send a video that exists on the Telegram servers (recommended) or upload a new video using multipart/form-data. More information on Sending Files ». Sending live photos by a URL is currently unsupported.
   * @param string $Photo The static photo to send. Pass a file_id as String to send a photo that exists on the Telegram servers (recommended) or upload a new photo using multipart/form-data. More information on Sending Files ». Sending live photos by a URL is currently unsupported.
   * @param int|null $Thread Unique identifier for the target message thread (topic) of a forum; for forum supergroups and private chats of bots with forum topic mode enabled only
   * @param string|null $BusinessId Unique identifier of the business connection on behalf of which the message will be sent
   * @param string|null $DirectTopicId Identifier of the direct messages topic to which the message will be sent; required if the message is sent to a direct messages chat
   * @param string|null $DirectSuggestions A JSON-serialized object containing the parameters of the suggested post to send; for direct messages chats only. If the message is sent as a reply to another suggested post, then that suggested post is automatically declined.
   * @param string|null $Caption Live photo caption (may also be used when resending live photos by file_id), 0-1024 characters after entities parsing
   * @param bool $CaptionAbove If the caption must be shown above the message media
   * @param TgParseMode $ParseMode Mode for parsing entities in the live photo caption. See formatting options for more details.
   * @param TblEntities|null $Entities A JSON-serialized list of special entities that appear in the caption, which can be specified instead of parse_mode
   * @param bool $DisableNotification Sends the message silently. Users will receive a notification with no sound.
   * @param bool $Protect Protects the contents of the sent message from forwarding and saving
   * @param bool $Spoiler If the live photo needs to be covered with a spoiler animation
   * @param bool $AllowPaid Pass True to allow up to 1000 messages per second, ignoring broadcasting limits for a fee of 0.1 Telegram Stars per message. The relevant Stars will be withdrawn from the bot's balance.
   * @param TgReplyParams|null $Reply Description of the message to reply to
   * @param TblMarkup|null $Markup Additional interface options. A JSON-serialized object for an inline keyboard, custom reply keyboard, instructions to remove a reply keyboard or to force a reply from the user.
   * @param string|null $Effect Unique identifier of the message effect to be added to the message; for private chats only
   * @param int|null $EphemeralUser A JSON-serialized object containing the parameters of the ephemeral message to send
   * @return TgPhotoLive On success, the sent Message is returned.
   */
  public function PhotoLiveSend(
    string $PhotoLive,
    string $Photo,
    int|string|null $Chat,
    int|null $Thread = null,
    string|null $BusinessId = null,
    string|null $DirectTopicId = null,
    TgSuggestedPostParameters|null $DirectSuggestions = null,
    string|null $Caption = null,
    bool $CaptionAbove = false,
    TgParseMode $ParseMode = TgParseMode::Html,
    TblEntities|null $Entities = null,
    bool $DisableNotification = false,
    bool $Protect = false,
    bool $Spoiler = false,
    bool $AllowPaid = false,
    TgReplyParams|null $Reply = null,
    TblMarkup|null $Markup = null,
    string|null $Effect = null,
    TgEphemeralMessageParameters|null $Ephemeral = null
  ):TgPhotoLive{
    $param['live_photo'] = $PhotoLive;
    $param['photo'] = $Photo;
    if(empty($BusinessId) === false):
      $param['business_connection_id'] = $BusinessId;
    endif;
    if(empty($Chat) === false):
      $param['chat_id'] = $Chat;
    endif;
    if(empty($Thread) === false):
      $param['message_thread_id'] = $Thread;
    endif;
    if(empty($DirectTopicId) === false):
      $param['direct_messages_topic_id'] = $DirectTopicId;
    endif;
    if($DirectTopicId instanceof TgEphemeralMessageParameters):
      $param['ephemeral_message_parameters'] = $Ephemeral->ToArray();
    endif;
    TgCaptionable::Build(get_defined_vars(), $param);
    if($Spoiler):
      $param['has_spoiler'] = true;
    endif;
    if($DisableNotification):
      $param['disable_notification'] = true;
    endif;
    if($Protect):
      $param['protect_content'] = true;
    endif;
    if($AllowPaid):
      $param['allow_paid_broadcast'] = true;
    endif;
    if(empty($Effect) === false):
      $param['message_effect_id'] = $Effect;
    endif;
    if($DirectSuggestions instanceof TgSuggestedPostParameters):
      $param['suggested_post_parameters'] = $DirectSuggestions->ToArray();
    endif;
    if($Reply instanceof TgReplyParams):
      $param['reply_parameters'] = $Reply->ToArray();
    endif;
    if($Markup instanceof TblMarkup):
      $param['reply_markup'] = $Markup->ToArray();
    endif;
    return $this->ServerMethod(
      TgMethods::PhotoLiveSend,
      $param,
      is_file($PhotoLive) or is_file($Photo) ? false : true
    );
  }

  /**
   * Use this method to send photos.
   * @param int|string $Chat Unique identifier for the target chat or username of the target channel (in the format @channelusername)
   * @param string $Photo Photo to send. Pass a file_id as String to send a photo that exists on the Telegram servers (recommended), pass an HTTP URL as a String for Telegram to get a photo from the Internet, or upload a new photo using multipart/form-data. The photo must be at most 10 MB in size. The photo's width and height must not exceed 10000 in total. Width and height ratio must be at most 20.
   * There are three ways to send files (photos, stickers, audio, media, etc.):
   * 1) If the file is already stored somewhere on the Telegram servers, you don't need to re-upload it: each file object has a file_id field, simply pass this file_id as a parameter instead of uploading. There are no limits for files sent this way.
   * 2) Provide Telegram with an HTTP URL for the file to be sent. Telegram will download and send the file. 5 MB max size for photos and 20 MB max for other types of content.
   * 3) Post the file using multipart/form-data in the usual way that files are uploaded via the browser. 10 MB max size for photos, 50 MB for other files.
   * 
   * Sending by file_id
   * - It is not possible to change the file type when resending by file_id. I.e. a video can't be sent as a photo, a photo can't be sent as a document, etc.
   * - It is not possible to resend thumbnails.
   * - Resending a photo by file_id will send all of its sizes.
   * - file_id is unique for each individual bot and can't be transferred from one bot to another.
   * - file_id uniquely identifies a file, but a file can have different valid file_ids even for the same bot.
   * 
   * Sending by URL
   * - When sending by URL the target file must have the correct MIME type (e.g., audio/mpeg for sendAudio, etc.).
   * - Other configurations may work but we can't guarantee that they will.
   * @param int $Thread Unique identifier for the target message thread (topic) of a forum; for forum supergroups and private chats of bots with forum topic mode enabled only
   * @param string $BusinessId Unique identifier of the business connection on behalf of which the message will be sent
   * @param string $Caption Photo caption (may also be used when resending photos by file_id), 0-1024 characters after entities parsing
   * @param TgParseMode|null $ParseMode Mode for parsing entities in the photo caption. See formatting options for more details.
   * @param TblEntities $Entities A list of special entities that appear in the caption, which can be specified instead of parse_mode
   * @param bool $DisableNotification Sends the message silently. Users will receive a notification with no sound.
   * @param bool $Protect Protects the contents of the sent message from forwarding and saving
   * @param TgReplyParams $Reply If the message is a reply, ID of the original message
   * @param TblMarkup $Markup Additional interface options. A object for an inline keyboard, custom reply keyboard, instructions to remove reply keyboard or to force a reply from the user.
   * @param bool $Spoiler If the photo needs to be covered with a spoiler animation
   * @param string $Effect Unique identifier of the message effect to be added to the message; for private chats only
   * @param bool $CaptionAbove If the caption must be shown above the message media
   * @param bool $AllowPaid Allow up to 1000 messages per second, ignoring broadcasting limits for a fee of 0.1 Telegram Stars per message. The relevant Stars will be withdrawn from the bot's balance
   * @param int $EphemeralUser For outgoing ephemeral messages, unique identifier of the user who will receive the message; for group and supergroup chats only. It is not guaranteed that the user will receive the message, especially if they are offline. See ephemeral message sending for more details.
   * @return TgPhoto On success, the sent Message is returned.
   * @throws TblException
   * @link https://core.telegram.org/bots/api#sendphoto
   */
  public function PhotoSend(
    int|string $Chat,
    string $Photo,
    int|null $Thread = null,
    string|null $BusinessId = null,
    string|null $Caption = null,
    bool $CaptionAbove = false,
    TgParseMode|null $ParseMode = null,
    TblEntities|null $Entities = null,
    bool $DisableNotification = false,
    bool $Protect = false,
    bool $Spoiler = false,
    bool $AllowPaid = false,
    TgReplyParams|null $Reply = null,
    TblMarkup|null $Markup = null,
    string|null $Effect = null,
    int|null $EphemeralUser = null
  ):TgPhoto{
    $param = TblPhotoSendMulti::BuildArgs(
      Chat: $Chat,
      Photo: $Photo,
      Thread: $Thread,
      BusinessId: $BusinessId,
      Caption: $Caption,
      CaptionAbove: $CaptionAbove,
      ParseMode: $ParseMode,
      Entities: $Entities,
      DisableNotification: $DisableNotification,
      Protect: $Protect,
      Spoiler: $Spoiler,
      Reply: $Reply,
      Markup: $Markup,
      Effect: $Effect,
      AllowPaid: $AllowPaid,
      EphemeralUser: $EphemeralUser
    );
    $return = $this->ServerMethod(
      TgMethods::PhotoSend,
      $param,
      is_file($Photo) ? false : true
    );
    return new TgPhoto($return);
  }

  /**
   * Send photo to many chats at once. Carefully with server limits.
   * https://core.telegram.org/bots/faq#my-bot-is-hitting-limits-how-do-i-avoid-this
   * @return TgPhoto[]
   * @throws TblException
   */
  public function PhotoSendMulti(
    TblPhotoSendMulti $Params
  ):array{
    /**
     * @var TblBasics $this
     */
    $return = $this->ServerMethodMulti(
      TgMethods::PhotoSend,
      $Params->GetArray()
    );
    foreach($return as &$answer):
      if(($answer instanceof TblException) === false):
        $answer = new TgPhoto($answer);
      endif;
    endforeach;
    return $return;
  }
}