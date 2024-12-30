-- Active: 1734709190210@@35.234.125.76@3306@unitt_db
CREATE TABLE
    POST (
        ID INT PRIMARY KEY AUTO_INCREMENT,
        Title VARCHAR(255) NOT NULL,
        TextContent TEXT,
        UploadTime DATETIME NOT NULL,
        UpdateTime DATETIME,
        Owner INT NOT NULL,
        FOREIGN KEY (Owner) REFERENCES USER (USERID) ON DELETE CASCADE
    );

CREATE TABLE
    POST_COMMENT (
        ID INT PRIMARY KEY AUTO_INCREMENT,
        Content TEXT NOT NULL,
        UploadTime DATETIME NOT NULL,
        UpdateTime DATETIME,
        PostID INT NOT NULL,
        Owner INT NOT NULL,
        FOREIGN KEY (PostID) REFERENCES POST (ID) ON DELETE CASCADE,
        FOREIGN KEY (Owner) REFERENCES USER (USERID) ON DELETE CASCADE
    );

CREATE TABLE
    REPLY (
        ID INT PRIMARY KEY AUTO_INCREMENT,
        Content TEXT NOT NULL,
        UploadTime DATETIME NOT NULL,
        UpdateTime DATETIME,
        CommentID INT NOT NULL,
        OWNER INT NOT NULL,
        FOREIGN KEY (CommentID) REFERENCES POST_COMMENT (ID) ON DELETE CASCADE,
        FOREIGN KEY (OWNER) REFERENCES USER (ID) ON DELETE CASCADE
    );

CREATE TABLE
    POST_IMAGE (
        ID INT PRIMARY KEY AUTO_INCREMENT,
        File MEDIUMBLOB NOT NULL,
        PostID INT NOT NULL,
        FOREIGN KEY (PostID) REFERENCES POST (ID) ON DELETE CASCADE
    );

CREATE TABLE
    POST_LINK (
        ID INT PRIMARY KEY AUTO_INCREMENT,
        URL VARCHAR(2083) NOT NULL,
        PostID INT NOT NULL,
        FOREIGN KEY (PostID) REFERENCES POST (ID) ON DELETE CASCADE
    );

CREATE TABLE
    TAG (
        ID INT PRIMARY KEY AUTO_INCREMENT,
        Name VARCHAR(50) NOT NULL UNIQUE
    );

CREATE TABLE
    POST_TAG (
        PostID INT NOT NULL,
        TagID INT NOT NULL,
        PRIMARY KEY (PostID, TagID),
        FOREIGN KEY (PostID) REFERENCES POST (ID) ON DELETE CASCADE,
        FOREIGN KEY (TagID) REFERENCES TAG (ID) ON DELETE CASCADE
    );

CREATE TABLE
    VOTE (
        ID INT PRIMARY KEY AUTO_INCREMENT,
        Type ENUM ('Post', 'Comment', 'Reply') NOT NULL,
        Value INT NOT NULL CHECK (Value IN (1, -1)),
        VotedOnID INT NOT NULL,
        Owner INT NOT NULL,
        FOREIGN KEY (Owner) REFERENCES USER (USERID) ON DELETE CASCADE
    );

ALTER TABLE VOTE ADD UNIQUE INDEX unique_vote (VotedOnID, Owner, Type);

CREATE TABLE
    NOTIFICATIONS (
        ID INT PRIMARY KEY AUTO_INCREMENT,
        Type ENUM (
            'Comment',
            'Reply',
            'BanNotice',
            'NoViolation',
            'WarningReporter',
            'WarningReported',
            'registerAccept',
            'registerReject',
            'uploadAccept',
            'uploadReject'
        ) NOT NULL,
        ContentId INT,
        Receiver INT NOT NULL,
        Sender INT,
        NotificationTime TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
        FOREIGN KEY (Receiver) REFERENCES USER (USERID) ON DELETE CASCADE,
        FOREIGN KEY (Sender) REFERENCES USER (USERID) ON DELETE CASCADE
    );

CREATE TABLE
    REPORT (
        ID INT PRIMARY KEY AUTO_INCREMENT,
        Type ENUM ('Post', 'Comment', 'Reply', 'User') NOT NULL,
        Reason TEXT NOT NULL,
        ReportedContentID INT,
        ReportedUserID INT NOT NULL,
        Reporter INT NOT NULL,
        ReportTime TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
        FOREIGN KEY (ReportedUserID) REFERENCES USER (USERID) ON DELETE CASCADE,
        FOREIGN KEY (Reporter) REFERENCES USER (USERID) ON DELETE CASCADE
    );

-- Insert BanNotice notification
INSERT INTO
    NOTIFICATIONS (Type, ContentId, Receiver, Sender)
VALUES
    ('BanNotice', NULL, 3, NULL);

-- Insert NoViolation notification
INSERT INTO
    NOTIFICATIONS (Type, ContentId, Receiver, Sender)
VALUES
    ('NoViolation', NULL, 3, NULL);

-- Insert WarningReporter notification
INSERT INTO
    NOTIFICATIONS (Type, ContentId, Receiver, Sender)
VALUES
    ('WarningReporter', NULL, 3, 3);

-- Insert WarningReported notification
INSERT INTO
    NOTIFICATIONS (Type, ContentId, Receiver, Sender)
VALUES
    ('WarningReported', NULL, 3, 4);

-- Insert registerAccept notification
INSERT INTO
    NOTIFICATIONS (Type, ContentId, Receiver, Sender)
VALUES
    ('registerAccept', NULL, 3, 5);

-- Insert registerReject notification
INSERT INTO
    NOTIFICATIONS (Type, ContentId, Receiver, Sender)
VALUES
    ('registerReject', NULL, 3, 6);

-- Insert uploadAccept notification
INSERT INTO
    NOTIFICATIONS (Type, ContentId, Receiver, Sender)
VALUES
    ('uploadAccept', 103, 3, 7);

-- Insert uploadReject notification
INSERT INTO
    NOTIFICATIONS (Type, ContentId, Receiver, Sender)
VALUES
    ('uploadReject', 104, 3, 8);
